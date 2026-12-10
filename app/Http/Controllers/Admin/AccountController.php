<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.account.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', 'different:current_password', Password::min(12)->letters()->numbers()],
        ], [
            'phone.regex' => 'Enter a valid phone number (digits, spaces, + - and brackets only).',
            'current_password.required_with' => 'Enter your current password to set a new one.',
            'current_password.current_password' => 'Your current password is not correct.',
            'password.confirmed' => 'The two new passwords do not match.',
            'password.different' => 'The new password must be different from the current one.',
            'password.min' => 'The password must be at least 12 characters.',
            'password.letters' => 'The password must contain letters.',
            'password.numbers' => 'The password must contain numbers.',
        ]);

        $user->forceFill([
            'name' => trim($data['name']),
            'phone' => filled($data['phone'] ?? null) ? trim($data['phone']) : null,
        ]);

        $passwordChanged = filled($data['password'] ?? null);

        if ($passwordChanged) {
            $user->password = Hash::make($data['password']);
            $user->setRememberToken(Str::random(60));
        }

        $user->save();

        if ($passwordChanged) {
            // Every other device is signed out; this one stays signed in.
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            }

            $request->session()->regenerate();
            Activity::log('password_changed', 'Changed own password');
        } else {
            Activity::log('account_updated', 'Updated own account details');
        }

        return redirect()->route('admin.account.edit')
            ->with('success', $passwordChanged ? 'Password changed. Other devices have been signed out.' : 'Account saved.');
    }
}
