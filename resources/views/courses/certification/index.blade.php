@extends('layouts.app')

@section('title', 'Certification Programs | Intenext Solutions')
@section('meta_description', 'Online certification programs for students from Intenext Solutions. Learn at your own pace, pass the assessment and download your certificate.')

@push('head')
@if($courses->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Certification Programs"
    subtitle="Online programs for individual students. Learn at your own pace, pass the assessment and download your certificate."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Certification Programs', null]]">
    <x-slot:actions>
        <a href="{{ route('student.login') }}" class="btn btn-light">Student Login</a>
        <a href="{{ route('student.register') }}" class="btn border border-white/40 text-white hover:bg-white hover:text-brand">Create Account</a>
    </x-slot:actions>
</x-site.page-header>

<section class="section">
    <div class="container-x">
        @if($courses->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">Our certification programs will be listed here soon.</p>
        @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($courses as $course)
            @include('courses._card', ['course' => $course])
            @endforeach
        </div>
        @endif
    </div>
</section>

<section class="section bg-surface">
    @include('courses._steps', [
    'heading' => 'From enrolment to certificate',
    'steps' => ['Choose a program', 'Register or log in', 'Pay online', 'Study the material', 'Pass the assessment', 'Download your certificate'],
    ])
</section>

<x-site.cta-band title="Questions about a program?" text="Write to us and our team will help you choose the right one."
    primaryLabel="Contact Us" primaryUrl="/contact" secondaryLabel="All Courses & Programs" secondaryUrl="/courses" />
@endsection