<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Student;
use App\Support\PaymentFulfilment;
use App\Support\Razorpay;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentsLocalTest extends Command
{
    protected $signature = 'payments:local-test
                            {mode : selftest, simulate or cleanup}
                            {email? : Student email (simulate only)}
                            {slug? : URL name of the certification program (simulate only)}';

    protected $description = 'Local-only checks of the payment code. They need no Razorpay keys and never contact Razorpay.';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('This command only runs on a local copy of the website.');

            return self::FAILURE;
        }

        return match ($this->argument('mode')) {
            'selftest' => $this->selftest(),
            'simulate' => $this->simulate(),
            'cleanup' => $this->cleanup(),
            default => $this->stopWith('Mode must be selftest, simulate or cleanup.'),
        };
    }

    private function stopWith(string $message): int
    {
        $this->error($message);

        return self::FAILURE;
    }

    /** Signature checks and the webhook endpoint, using throw-away secrets that exist only during this run. */
    private function selftest(): int
    {
        config(['razorpay.key_secret' => 'selftest-key-secret', 'razorpay.webhook_secret' => 'selftest-webhook-secret']);

        $order = 'order_TEST123';
        $pay = 'pay_TEST456';
        $signature = hash_hmac('sha256', $order . '|' . $pay, 'selftest-key-secret');

        $results = [
            'Checkout signature accepted' => Razorpay::verifySignature($order, $pay, $signature) === true,
            'Altered payment ID rejected' => Razorpay::verifySignature($order, 'pay_OTHER', $signature) === false,
            'Altered order ID rejected' => Razorpay::verifySignature('order_OTHER', $pay, $signature) === false,
            'Empty signature rejected' => Razorpay::verifySignature($order, $pay, '') === false,
        ];

        $body = json_encode(['event' => 'test.ping', 'payload' => []]);
        $good = hash_hmac('sha256', $body, 'selftest-webhook-secret');

        $results['Webhook signature accepted'] = Razorpay::verifyWebhook($body, $good) === true;
        $results['Altered webhook body rejected'] = Razorpay::verifyWebhook($body . ' ', $good) === false;
        $results['Missing webhook signature rejected'] = Razorpay::verifyWebhook($body, '') === false;

        $call = function (string $signature) use ($body): int {
            $request = Request::create('/webhooks/razorpay', 'POST', [], [], [], [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_RAZORPAY_SIGNATURE' => $signature,
            ], $body);

            return app(\Illuminate\Contracts\Http\Kernel::class)->handle($request)->getStatusCode();
        };

        $okStatus = $call($good);
        $badStatus = $call('wrong-signature');
        config(['razorpay.webhook_secret' => '']);
        $noSecretStatus = $call($good);

        $results["Webhook address: correct signature gives 200 (got {$okStatus})"] = $okStatus === 200;
        $results["Webhook address: wrong signature gives 400 (got {$badStatus})"] = $badStatus === 400;
        $results["Webhook address: no secret set gives 503 (got {$noSecretStatus})"] = $noSecretStatus === 503;

        $failed = 0;
        foreach ($results as $label => $ok) {
            $this->line(($ok ? '  PASS  ' : '  FAIL  ') . $label);
            $failed += $ok ? 0 : 1;
        }

        if ($okStatus === 419 || $badStatus === 419) {
            $this->warn('HTTP 419 means the webhook address still needs the CSRF check switched off. Send this output and the file bootstrap/app.php.');
        }

        $this->newLine();
        $failed === 0 ? $this->info('All checks passed.') : $this->error("{$failed} check(s) failed.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }

    /** Behaves as if a payment had succeeded: runs the same code that follows a verified payment. */
    private function simulate(): int
    {
        $student = Student::where('email', strtolower((string) $this->argument('email')))->first();
        $course = Course::ofType('certification')->where('slug', (string) $this->argument('slug'))->first();

        if (! $student) {
            return $this->stopWith('No student with that email. Register the student first.');
        }

        if (! $course || (float) $course->fee <= 0) {
            return $this->stopWith('No certification program with that URL name and a fee above zero.');
        }

        $payment = Payment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => $course->fee,
            'currency' => 'INR',
            'status' => 'created',
            'razorpay_order_id' => 'order_LOCALTEST' . Str::upper(Str::random(8)),
            'terms_accepted_at' => now(),
            'ip_address' => '127.0.0.1',
        ]);

        PaymentFulfilment::fulfil($payment, 'pay_LOCALTEST' . Str::upper(Str::random(8)));

        $this->info("Simulated payment #{$payment->id}: {$student->email} now has access to {$course->title}.");
        $this->line('The receipt email is written to storage/logs/laravel.log when MAIL_MAILER=log.');

        return self::SUCCESS;
    }

    /** Removes only the payments (and the access they created) that this command made. */
    private function cleanup(): int
    {
        $payments = Payment::where('razorpay_order_id', 'like', 'order_LOCALTEST%')->get();

        Enrollment::whereIn('id', $payments->pluck('enrollment_id')->filter())->delete();
        $count = Payment::whereIn('id', $payments->pluck('id'))->delete();

        $this->info("Removed {$count} simulated payment(s) and the access they created.");

        return self::SUCCESS;
    }
}
