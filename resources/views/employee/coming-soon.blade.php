@extends('layouts.app')

@section('title', 'Employee Portal | Intenext Solutions')

@push('head')
<meta name="robots" content="noindex,follow">
@endpush

@section('content')
<x-site.page-header title="Employee Portal" subtitle="A secure sign-in for Intenext team members."
    :breadcrumbs="[['Home', '/'], ['Employee Login', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-xl rounded-2xl border border-slate-200/70 bg-white p-8 text-center shadow-sm">
            <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                <i data-lucide="briefcase" class="h-7 w-7"></i>
            </span>
            <h2 class="mt-5 text-2xl font-bold">The employee portal is coming soon</h2>
            <p class="mt-3 text-sm leading-relaxed text-muted">
                We are preparing a dedicated sign-in for our team members. Once it is ready, employees will log in here
                to reach their authorised dashboard.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
                <a href="{{ route('student.login') }}" class="btn btn-outline">Student Login</a>
            </div>
        </div>
    </div>
</section>
@endsection