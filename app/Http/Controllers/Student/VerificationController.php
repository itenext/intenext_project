<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function notice(Request $request)
    {
        if ($request->user('student')->hasVerifiedEmail()) {
            return redirect()->route('student.dashboard');
        }

        return view('student.verify.notice', ['student' => $request->user('student')]);
    }

    public function send(Request $request): RedirectResponse
    {
        $student = $request->user('student');

        if ($student->hasVerifiedEmail()) {
            return redirect()->route('student.dashboard');
        }

        try {
            $student->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'We could not send the email right now. Please try again in a few minutes.');
        }

        return back()->with('success', 'A new verification link has been sent to ' . $student->email . '.');
    }

    /** Opened from the email. The signed link and the hash together prove the student owns the address. */
    public function verify(Request $request, int $id, string $hash): RedirectResponse
    {
        $student = Student::findOrFail($id);

        abort_unless(hash_equals(sha1($student->getEmailForVerification()), $hash), 403);

        if (! $student->hasVerifiedEmail()) {
            $student->markEmailAsVerified();
        }

        $target = Auth::guard('student')->check() ? route('student.dashboard') : route('student.login');

        return redirect($target)->with('success', 'Your email is verified. You can now buy programs.');
    }
}
