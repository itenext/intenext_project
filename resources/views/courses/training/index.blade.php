@extends('layouts.app')

@section('title', 'Professional Training Courses | Intenext Solutions')
@section('meta_description', 'Offline classroom training courses at the Intenext training center. Apply for a course and our team will contact you to confirm your batch.')

@push('head')
@if($courses->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Professional Training Courses"
    subtitle="Offline classroom training at our physical training center. Apply, and our team will contact you to confirm your batch."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Professional Training', null]]" />

<section class="section">
    <div class="container-x">
        @if($courses->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">Our training courses will be listed here soon.</p>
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
    'heading' => 'From enquiry to classroom',
    'steps' => ['Explore the course', 'Apply now', 'Submit your details', 'Our team contacts you', 'Batch confirmation', 'Classroom training'],
    ])
    <p class="container-x mt-6 text-center text-sm text-muted">No online payment is needed to apply.</p>
</section>

<x-site.cta-band title="Want to know more before applying?" text="Talk to our team about batches, fees and eligibility."
    primaryLabel="Contact Us" primaryUrl="/contact" secondaryLabel="All Courses & Programs" secondaryUrl="/courses" />
@endsection