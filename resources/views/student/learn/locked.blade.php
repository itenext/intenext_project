@extends('layouts.student')

@section('title', 'Access ended | Intenext Solutions')

@section('content')
<x-site.page-header title="Access not available" :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], ['Access', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-xl rounded-2xl border border-slate-200/70 bg-white p-8 text-center shadow-sm">
            <p class="text-base font-semibold text-brand-deep">Your access to "{{ $enrollment->course->title }}" is not active.</p>
            <p class="mt-2 text-sm text-muted">It may have ended or been cancelled. Please contact us if you think this is a mistake.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('student.dashboard') }}" class="btn btn-outline">My Courses</a>
                <a href="/contact" class="btn btn-primary">Contact Us</a>
            </div>
        </div>
    </div>
</section>
@endsection