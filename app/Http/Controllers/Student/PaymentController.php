<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Support\PaymentFulfilment;
use App\Support\Razorpay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    private function owned(Request $request, Payment $payment): Payment
    {
        abort_unless($payment->student_id === $request->user('student')->id, 404);

        return $payment->loadMissing('course');
    }

    public function index(Request $request)
    {
        return view('student.payments', [
            'payments' => $request->user('student')->payments()
                ->with('course')
                ->whereIn('status', ['paid', 'refunded'])
                ->latest('id')
                ->get(),
        ]);
    }

    public function pay(Request $request, Payment $payment)
    {
        $payment = $this->owned($request, $payment);

        if ($payment->status !== 'created') {
            return redirect()->route('student.payment.receipt', $payment);
        }

        if (! Razorpay::configured() || ! $payment->razorpay_order_id) {
            return redirect()->route('student.dashboard')->with('error', 'Online payment is not available right now. Please contact us.');
        }

        $student = $request->user('student');
        $phone = preg_replace('/[^\d+]/', '', (string) $student->phone);

        $options = [
            'key' => Razorpay::keyId(),
            'amount' => $payment->paise,
            'currency' => 'INR',
            'name' => config('intenext.name'),
            'description' => $payment->course->title,
            'order_id' => $payment->razorpay_order_id,
            'prefill' => array_filter(['name' => $student->name, 'email' => $student->email, 'contact' => $phone]),
            'theme' => ['color' => '#30385F'],
        ];

        return view('student.checkout.pay', [
            'payment' => $payment,
            'options' => $options,
            'test' => Razorpay::isTest(),
        ]);
    }

    public function verify(Request $request, Payment $payment)
    {
        $payment = $this->owned($request, $payment);

        if ($payment->status === 'paid') {
            return redirect()->route('student.payment.receipt', $payment);
        }

        $data = $request->validate([
            'razorpay_payment_id' => ['required', 'string', 'regex:/^pay_[A-Za-z0-9]+$/'],
            'razorpay_order_id' => ['required', 'string', 'regex:/^order_[A-Za-z0-9]+$/'],
            'razorpay_signature' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/'],
        ]);

        if (
            $data['razorpay_order_id'] !== $payment->razorpay_order_id
            || ! Razorpay::verifySignature($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'])
        ) {
            Log::warning('Razorpay signature check failed', ['payment' => $payment->id, 'student' => $payment->student_id]);

            return redirect()->route('student.payment.pay', $payment)
                ->with('error', 'We could not verify this payment. If money was deducted, it will be confirmed automatically, or please contact us with your payment ID.');
        }

        try {
            PaymentFulfilment::confirm($payment, $data['razorpay_payment_id']);
        } catch (\Throwable $e) {
            report($e);

            // The signature was valid, so the money most likely arrived. The webhook will finish the job.
            return redirect()->route('student.payment.receipt', $payment)
                ->with('error', 'Your payment is being confirmed. If your access does not appear within a few minutes, please contact us.');
        }

        return redirect()->route('student.payment.receipt', $payment)->with('success', 'Payment received. Your access is now active.');
    }

    public function receipt(Request $request, Payment $payment)
    {
        $payment = $this->owned($request, $payment);

        return view('student.checkout.receipt', ['payment' => $payment]);
    }
}
