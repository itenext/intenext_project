@extends('layouts.student')

@section('title', 'Forgot Password | Intenext Solutions')

@section('content')
<x-site.page-header title="Forgot Password" subtitle="We will email you a link to set a new password."
    :breadcrumbs="[['Home', '/'], ['Student Login', '/student/login'], ['Forgot Password', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-md rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
            @if(session('success'))
            <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('student.password.email') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="field-label">Your email</label>
                    <input id="email" name="email" type="email" required autofocus autocomplete="email" value="{{ old('email') }}" class="field-input">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn btn-primary w-full">Send Reset Link</button>
            </form>

            <p class="mt-6 text-center text-sm text-muted">
                <a href="{{ route('student.login') }}" class="font-semibold text-accent hover:underline">Back to login</a>
            </p>
        </div>
    </div>
</section>
@endsection