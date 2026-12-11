<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Support\PaymentFulfilment;
use App\Support\Razorpay;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        if (! filled(config('razorpay.webhook_secret'))) {
            return response('Webhook secret is not configured.', 503);
        }

        // The signature is checked on the exact raw body Razorpay sent.
        if (! Razorpay::verifyWebhook($request->getContent(), (string) $request->header('X-Razorpay-Signature'))) {
            return response('Invalid signature.', 400);
        }

        $event = (string) $request->json('event');
        $entity = (array) $request->json('payload.payment.entity', []);
        $orderId = $entity['order_id'] ?? $request->json('payload.order.entity.id');
        $paymentId = $entity['id'] ?? null;

        try {
            match ($event) {
                'payment.captured', 'order.paid' => $this->paid($orderId, $paymentId),
                'payment.failed' => $this->failed($orderId, $entity),
                'refund.processed' => $this->refunded((array) $request->json('payload.refund.entity', [])),
                default => null,
            };
        } catch (\Throwable $e) {
            report($e);

            // A 500 makes Razorpay try again later.
            return response('Could not process the event.', 500);
        }

        return response('ok', 200);
    }

    private function paid(?string $orderId, ?string $paymentId): void
    {
        if (! $orderId || ! $paymentId) {
            return;
        }

        $payment = Payment::where('razorpay_order_id', $orderId)->first();

        if ($payment && $payment->status === 'created') {
            PaymentFulfilment::confirm($payment, $paymentId);
        }
    }

    private function failed(?string $orderId, array $entity): void
    {
        if (! $orderId) {
            return;
        }

        $payment = Payment::where('razorpay_order_id', $orderId)->first();

        // The student may still retry the same order, so only a note is saved.
        if ($payment && $payment->status === 'created') {
            $payment->update(['failure_reason' => Str::limit((string) ($entity['error_description'] ?? 'Payment failed'), 250, '')]);
        }
    }

    private function refunded(array $refund): void
    {
        $paymentId = $refund['payment_id'] ?? null;

        if (! $paymentId) {
            return;
        }

        $payment = Payment::where('razorpay_payment_id', $paymentId)->first();

        // Only a full refund takes the access away.
        if ($payment && (int) ($refund['amount'] ?? 0) >= $payment->paise) {
            PaymentFulfilment::markRefunded($payment);
        }
    }
}
