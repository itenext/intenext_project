@extends('layouts.student')

@section('title', 'Create Student Account | Intenext Solutions')

@section('content')
<x-site.page-header title="Create Your Student Account" subtitle="Register once to buy and study certification programs."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Register', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-md rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('student.register.submit') }}" class="relative space-y-5">
                @csrf

                <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                    <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div>
                    <label for="name" class="field-label">Full name *</label>
                    <input id="name" name="name" type="text" required maxlength="120" autocomplete="name" value="{{ old('name') }}" class="field-input">
                    <p class="mt-1.5 text-xs text-muted">Write it exactly as you want it on your certificate.</p>
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="field-label">Email *</label>
                    <input id="email" name="email" type="email" required maxlength="190" autocomplete="email" value="{{ old('email') }}" class="field-input">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="field-label">Phone</label>
                    <input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel" value="{{ old('phone') }}" class="field-input">
                    @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="field-label">Password *</label>
                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="field-input">
                    <p class="mt-1.5 text-xs text-muted">At least 8 characters, with letters and numbers.</p>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="field-label">Confirm password *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="field-input">
                </div>

                <button type="submit" class="btn btn-primary w-full">Create Account</button>
                <p class="text-xs text-muted">
                    By registering you agree to our <a href="/terms-and-conditions" class="font-medium text-accent underline">Terms &amp; Conditions</a>
                    and <a href="/privacy-policy" class="font-medium text-accent underline">Privacy Policy</a>.
                </p>
            </form>

            <p class="mt-6 text-center text-sm text-muted">
                Already registered? <a href="{{ route('student.login') }}" class="font-semibold text-accent hover:underline">Log in</a>
            </p>
        </div>
    </div>
</section>
@endsection