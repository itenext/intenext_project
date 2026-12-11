@extends('layouts.student')

@section('title', 'Verify your email | Intenext Solutions')

@section('content')
<x-site.page-header title="Verify your email" subtitle="We need to confirm your email address before you can buy a program."
    :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], ['Verify Email', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-lg rounded-2xl border border-slate-200/70 bg-white p-6 text-center shadow-sm sm:p-8">
            @if(session('success'))
            <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
            @endif

            <p class="text-base font-semibold text-brand-deep">Check your inbox</p>
            <p class="mt-2 text-sm text-muted">
                We sent a verification link to <strong class="text-ink">{{ $student->email }}</strong>.
                Click it to continue. The link works for 60 minutes. Please also look in your spam folder.
            </p>

            <form method="POST" action="{{ route('student.verification.send') }}" class="mt-6">
                @csrf
                <button type="submit" class="btn btn-primary">Send the link again</button>
            </form>

            <p class="mt-5 text-sm text-muted"><a href="{{ route('student.dashboard') }}" class="font-semibold text-accent hover:underline">Back to My Courses</a></p>
        </div>
    </div>
</section>
@endsection