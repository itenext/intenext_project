@extends('layouts.student')

@section('title', 'Student Login | Intenext Solutions')

@section('content')
<x-site.page-header title="Student Login" subtitle="Log in to continue your certification programs."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Student Login', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-md rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
            @if(session('success'))
            <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('student.login.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="field-label">Email</label>
                    <input id="email" name="email" type="email" required autofocus autocomplete="username" value="{{ old('email') }}" class="field-input">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="field-label">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="field-input">
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center justify-between gap-3 text-sm">
                    <label class="flex items-center gap-2 text-muted">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent"> Keep me signed in
                    </label>
                    <a href="{{ route('student.password.request') }}" class="font-semibold text-accent hover:underline">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary w-full">Log In</button>
            </form>

            <p class="mt-6 text-center text-sm text-muted">
                New here? <a href="{{ route('student.register') }}" class="font-semibold text-accent hover:underline">Create a student account</a>
            </p>
        </div>
    </div>
</section>
@endsection