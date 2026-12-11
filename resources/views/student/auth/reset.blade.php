@extends('layouts.student')

@section('title', 'Set a New Password | Intenext Solutions')

@section('content')
    <x-site.page-header title="Set a New Password" subtitle="Choose a new password for your student account."
        :breadcrumbs="[['Home', '/'], ['Student Login', '/student/login'], ['New Password', null]]" />

    <section class="section">
        <div class="container-x">
            <div class="mx-auto max-w-md rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
                <form method="POST" action="{{ route('student.password.update') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email', $email) }}" class="field-input">
                        @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="field-label">New password</label>
                        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="field-input">
                        <p class="mt-1.5 text-xs text-muted">At least 8 characters, with letters and numbers.</p>
                        @error('password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="field-label">Confirm new password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="field-input">
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Change Password</button>
                </form>
            </div>
        </div>
    </section>
@endsection