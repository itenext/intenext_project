<?php

namespace App\Support;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class Razorpay
{
    private const API = 'https://api.razorpay.com/v1';

    public static function configured(): bool
    {
        return filled(config('razorpay.key_id')) && filled(config('razorpay.key_secret'));
    }

    public static function keyId(): string
    {
        return (string) config('razorpay.key_id');
    }

    public static function isTest(): bool
    {
        return str_starts_with(self::keyId(), 'rzp_test_');
    }

    private static function client(): PendingRequest
    {
        return Http::withBasicAuth(self::keyId(), (string) config('razorpay.key_secret'))
            ->acceptJson()
            ->timeout(20);
    }

    /** Throws a RuntimeException with a safe message (never the secret) when Razorpay does not answer with success. */
    private static function ensure($response, string $what): array
    {
        if (! $response->successful()) {
            throw new RuntimeException("Razorpay: {$what} failed (HTTP {$response->status()}: " . ($response->json('error.description') ?: 'no details') . ').');
        }

        return (array) $response->json();
    }

    public static function ping(): void
    {
        self::ensure(self::client()->get(self::API . '/orders', ['count' => 1]), 'key check');
    }

    public static function createOrder(int $paise, string $receipt, array $notes = []): array
    {
        return self::ensure(self::client()->post(self::API . '/orders', [
            'amount' => $paise,
            'currency' => 'INR',
            'receipt' => $receipt,
            'notes' => $notes,
        ]), 'creating the order');
    }

    public static function fetchPayment(string $paymentId): array
    {
        if (! preg_match('/^pay_[A-Za-z0-9]+$/', $paymentId)) {
            throw new RuntimeException('Razorpay: invalid payment id.');
        }

        return self::ensure(self::client()->get(self::API . '/payments/' . $paymentId), 'fetching the payment');
    }

    public static function capturePayment(string $paymentId, int $paise): array
    {
        if (! preg_match('/^pay_[A-Za-z0-9]+$/', $paymentId)) {
            throw new RuntimeException('Razorpay: invalid payment id.');
        }

        return self::ensure(self::client()->post(self::API . '/payments/' . $paymentId . '/capture', [
            'amount' => $paise,
            'currency' => 'INR',
        ]), 'capturing the payment');
    }

    /** The checkout signature: HMAC-SHA256 of "order_id|payment_id" with the key secret. */
    public static function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, (string) config('razorpay.key_secret'));

        return hash_equals($expected, $signature);
    }

    /** The webhook signature: HMAC-SHA256 of the raw request body with the webhook secret. */
    public static function verifyWebhook(string $body, string $signature): bool
    {
        $secret = (string) config('razorpay.webhook_secret');

        if ($secret === '' || $signature === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $body, $secret), $signature);
    }
}
