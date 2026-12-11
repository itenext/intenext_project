<?php

namespace App\Console\Commands;

use App\Support\Razorpay;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RazorpayCheck extends Command
{
    protected $signature = 'razorpay:check {--webhook : Also send two test events to this website\'s webhook address}';

    protected $description = 'Check the Razorpay keys (secrets are never printed) and, optionally, the webhook.';

    public function handle(): int
    {
        if (! Razorpay::configured()) {
            $this->error('RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET are not set in .env.');

            return self::FAILURE;
        }

        $this->line('Mode           : ' . (Razorpay::isTest() ? 'TEST (no real money)' : 'LIVE (real money)'));
        $this->line('Webhook secret : ' . (filled(config('razorpay.webhook_secret')) ? 'set' : 'not set'));

        try {
            Razorpay::ping();
            $this->info('Razorpay accepted the keys.');
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        if (! $this->option('webhook')) {
            return self::SUCCESS;
        }

        $secret = (string) config('razorpay.webhook_secret');
        if ($secret === '') {
            $this->warn('Set RAZORPAY_WEBHOOK_SECRET in .env to test the webhook.');

            return self::FAILURE;
        }

        $url = rtrim((string) config('app.url'), '/') . '/webhooks/razorpay';
        $body = json_encode(['event' => 'test.ping', 'payload' => []]);
        $this->line("Webhook address: {$url}");

        $good = Http::timeout(15)->withHeaders(['X-Razorpay-Signature' => hash_hmac('sha256', $body, $secret)])->withBody($body, 'application/json')->post($url);
        $bad = Http::timeout(15)->withHeaders(['X-Razorpay-Signature' => 'wrong'])->withBody($body, 'application/json')->post($url);

        $this->line('Correct signature : HTTP ' . $good->status() . ' (expected 200)');
        $this->line('Wrong signature   : HTTP ' . $bad->status() . ' (expected 400)');

        return $good->status() === 200 && $bad->status() === 400 ? self::SUCCESS : self::FAILURE;
    }
}
