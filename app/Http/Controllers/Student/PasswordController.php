<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordController extends Controller
{
    public function showForgot()
    {
        return view('student.auth.forgot');
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        try {
            Password::broker('students')->sendResetLink(['email' => strtolower(trim($request->input('email')))]);
        } catch (\Throwable $e) {
            report($e);
        }

        // Same answer whether the email exists or not, so accounts cannot be discovered.
        return back()->with('success', 'If an account exists for this email, we have sent a link to reset the password. Please check your inbox and spam folder.');
    }

    public function showReset(Request $request, string $token)
    {
        return view('student.auth.reset', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'password.confirmed' => 'The two passwords do not match.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.letters' => 'The password must contain letters.',
            'password.numbers' => 'The password must contain numbers.',
        ]);

        $status = Password::broker('students')->reset(
            ['email' => strtolower(trim($data['email'])), 'password' => $data['password'], 'password_confirmation' => $data['password'], 'token' => $data['token']],
            function ($student, $password) {
                $student->forceFill(['password' => $password])->setRememberToken(Str::random(60));
                $student->save();

                event(new PasswordReset($student));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('student.login')->with('success', 'Your password has been changed. Please log in.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
    }
}
