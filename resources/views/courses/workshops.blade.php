@extends('layouts.app')

@section('title', 'College Workshops & Bootcamps | Intenext Solutions')
@section('meta_description', 'Technical workshops and bootcamps for government and private colleges, engineering colleges and universities, from Intenext Solutions.')

@php
// The enquiry form arrives in a later step; until then enquiries go through the Contact page.
$hasForm = \Illuminate\Support\Facades\Route::has('courses.workshops.enquiry');
$enquiryUrl = $hasForm ? route('courses.workshops.enquiry') : '/contact';
$enquiryLabel = $hasForm ? 'Request a Workshop' : 'Contact Us for a Workshop';
@endphp

@section('content')
<x-site.page-header title="College Workshops & Bootcamps"
    subtitle="Technical workshops and bootcamps delivered at government and private colleges, engineering colleges and universities."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['College Workshops', null]]">
    <x-slot:actions>
        <a href="{{ $enquiryUrl }}" class="btn btn-light">{{ $enquiryLabel }} <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
    </x-slot:actions>
</x-site.page-header>

@if($topics->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Workshop topics" title="Choose a topic for your students"
            text="Every workshop can be adapted to your students' level and your institution's schedule." />

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($topics as $topic)
            <div class="card reveal flex items-start gap-4 !p-5">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="{{ $topic->icon ?: 'sparkles' }}" class="h-5 w-5"></i>
                </span>
                <div>
                    <h3 class="text-base font-bold">{{ $topic->name }}</h3>
                    @if($topic->short_description)
                    <p class="mt-1 text-sm leading-relaxed text-muted">{{ $topic->short_description }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($packages->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Workshop packages" title="Packages and starting fees"
            text="These are starting fees. We send you a quotation after your enquiry." />

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($packages as $package)
            <div class="card reveal flex flex-col">
                <p class="eyebrow">{{ $package->duration_label }}</p>
                <h3 class="mt-2 text-lg font-bold">{{ $package->name }}</h3>
                @if($package->description)
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $package->description }}</p>
                @endif
                <p class="mt-auto pt-6 font-display text-2xl font-extrabold text-brand-deep">
                    @if($package->fee_label)
                    <span class="block text-xs font-semibold uppercase tracking-wide text-muted">Starting at</span>
                    {{ $package->fee_label }}
                    @else
                    On request
                    @endif
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section">
    @include('courses._steps', [
    'heading' => 'From enquiry to workshop',
    'steps' => ['Explore workshops', 'Submit an enquiry', 'We contact you', 'Receive a quotation', 'Confirm the workshop', 'Workshop at your college'],
    ])
    <p class="container-x mt-6 text-center text-sm text-muted">Workshops are arranged by quotation. There is no online checkout.</p>
</section>

<x-site.cta-band title="Bring a workshop to your college" text="Tell us your topic, students and preferred dates. We will reply with a quotation."
    :primaryLabel="$enquiryLabel" :primaryUrl="$enquiryUrl" secondaryLabel="All Courses & Programs" secondaryUrl="/courses" />
@endsection