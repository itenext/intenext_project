<?php

namespace App\Support;

use App\Mail\StudentPaymentReceipt;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class PaymentFulfilment
{
    /**
     * Asks Razorpay itself about the payment and, only when everything matches
     * (order, amount, currency and captured), gives the student access.
     */
    public static function confirm(Payment $payment, string $razorpayPaymentId): Enrollment
    {
        if (! Razorpay::configured()) {
            throw new RuntimeException('Online payment is not configured.');
        }

        $remote = Razorpay::fetchPayment($razorpayPaymentId);

        if (($remote['order_id'] ?? null) !== $payment->razorpay_order_id) {
            throw new RuntimeException('The payment belongs to a different order.');
        }

        if ((int) ($remote['amount'] ?? 0) !== $payment->paise || ($remote['currency'] ?? '') !== 'INR') {
            throw new RuntimeException('The paid amount does not match the order.');
        }

        $status = (string) ($remote['status'] ?? '');

        // Some accounts only authorise; the money is taken when we capture.
        if ($status === 'authorized') {
            $remote = Razorpay::capturePayment($razorpayPaymentId, $payment->paise);
            $status = (string) ($remote['status'] ?? '');
        }

        if ($status !== 'captured') {
            throw new RuntimeException("The payment is not complete (status: {$status}).");
        }

        return self::fulfil($payment, $razorpayPaymentId);
    }

    /** Marks the payment paid and creates or restores the enrolment. Safe to call twice. */
    public static function fulfil(Payment $payment, string $razorpayPaymentId): Enrollment
    {
        $newly = false;

        $enrollment = DB::transaction(function () use ($payment, $razorpayPaymentId, &$newly) {
            $locked = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === 'paid') {
                return Enrollment::findOrFail($locked->enrollment_id);
            }

            if ($locked->status !== 'created') {
                throw new RuntimeException('This payment can no longer be completed.');
            }

            $enrollment = Enrollment::query()
                ->where('student_id', $locked->student_id)
                ->where('course_id', $locked->course_id)
                ->lockForUpdate()
                ->first();

            $attributes = [
                'status' => 'active',
                'source' => 'payment',
                'amount_paid' => $locked->amount,
                'access_expires_at' => null,
            ];

            if ($enrollment) {
                $enrollment->update($attributes);
            } else {
                $enrollment = Enrollment::create($attributes + [
                    'student_id' => $locked->student_id,
                    'course_id' => $locked->course_id,
                ]);
            }

            $locked->update([
                'status' => 'paid',
                'razorpay_payment_id' => $razorpayPaymentId,
                'enrollment_id' => $enrollment->id,
                'paid_at' => now(),
                'failure_reason' => null,
            ]);

            $newly = true;

            return $enrollment;
        });

        if ($newly) {
            self::announce($payment->fresh(['student', 'course']));
        }

        return $enrollment;
    }

    /** After a full refund the student's access is cancelled. */
    public static function markRefunded(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $locked = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'paid') {
                return;
            }

            $locked->update(['status' => 'refunded', 'refunded_at' => now()]);

            if ($locked->enrollment_id) {
                Enrollment::whereKey($locked->enrollment_id)->update(['status' => 'cancelled']);
            }
        });

        Activity::log('payment_refunded', "Payment {$payment->razorpay_payment_id} was refunded; access cancelled", $payment);
    }

    private static function announce(Payment $payment): void
    {
        Activity::log('payment_received', "Payment {$payment->amount_label} received for {$payment->course->title} from {$payment->student->email}", $payment);

        defer(function () use ($payment) {
            try {
                Mail::to($payment->student->email)->send(new StudentPaymentReceipt($payment));

                if ($to = config('intenext.notify_email')) {
                    Mail::raw(
                        "New course purchase\n\nProgram: {$payment->course->title}\nStudent: {$payment->student->name} ({$payment->student->email})\nAmount: {$payment->amount_label}\nPayment ID: {$payment->razorpay_payment_id}\n",
                        fn($message) => $message->to($to)->subject('New course purchase: ' . $payment->course->title)
                    );
                }
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }
}
