<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Student;
use App\Support\Razorpay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $course = $this->course($slug);
        $student = $request->user('student');

        if ($redirect = $this->blocked($student, $course)) {
            return $redirect;
        }

        return view('student.checkout.show', [
            'course' => $course,
            'student' => $student,
            'available' => Razorpay::configured(),
            'test' => Razorpay::isTest(),
            'hadAccess' => $student->enrollments()->where('course_id', $course->id)->exists(),
        ]);
    }

    public function order(Request $request, string $slug): RedirectResponse
    {
        $course = $this->course($slug);
        $student = $request->user('student');

        if ($redirect = $this->blocked($student, $course)) {
            return $redirect;
        }

        if (! Razorpay::configured()) {
            return back()->with('error', 'Online payment is not available right now. Please contact us.');
        }

        $request->validate(['terms' => ['accepted']], [
            'terms.accepted' => 'Please tick the box to confirm you agree to the terms and the no-refund policy.',
        ]);

        // The amount always comes from the database.
        $amount = round((float) $course->fee, 2);

        // Reuse an unfinished order from the last 30 minutes instead of creating a new one.
        $payment = Payment::query()
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->where('status', 'created')
            ->whereNotNull('razorpay_order_id')
            ->where('created_at', '>=', now()->subMinutes(30))
            ->latest('id')
            ->first();

        if (! $payment || (float) $payment->amount !== $amount) {
            $payment = Payment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'amount' => $amount,
                'currency' => 'INR',
                'status' => 'created',
                'terms_accepted_at' => now(),
                'ip_address' => $request->ip(),
            ]);

            try {
                $order = Razorpay::createOrder($payment->paise, 'INX-' . $payment->id, [
                    'student_id' => (string) $student->id,
                    'course' => mb_substr($course->title, 0, 100),
                ]);

                $payment->update(['razorpay_order_id' => $order['id'], 'receipt' => 'INX-' . $payment->id]);
            } catch (\Throwable $e) {
                report($e);
                $payment->delete();

                return back()->with('error', 'We could not start the payment right now. Please try again in a few minutes.');
            }
        } else {
            $payment->update(['terms_accepted_at' => now()]);
        }

        return redirect()->route('student.payment.pay', $payment);
    }

    private function course(string $slug): Course
    {
        $course = Course::ofType('certification')->published()->where('slug', $slug)->firstOrFail();

        abort_unless((float) $course->fee > 0, 404);

        return $course;
    }

    /** Returns a redirect when this student cannot buy the program right now. */
    private function blocked(Student $student, Course $course): ?RedirectResponse
    {
        if (! $student->hasVerifiedEmail()) {
            return redirect()->route('student.verification.notice')
                ->with('error', 'Please verify your email address before buying a program.');
        }

        $enrollment = $student->enrollments()->where('course_id', $course->id)->first();

        if ($enrollment && $enrollment->isUsable()) {
            return redirect()->route('student.learn', $enrollment)
                ->with('success', 'You already have access to this program.');
        }

        return null;
    }
}
