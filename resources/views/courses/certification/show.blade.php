@extends('layouts.app')

@section('title', $course->meta_title ?: $course->title . ' | Certification Program | Intenext Solutions')
@section('meta_description', $course->meta_description ?: ($course->short_description ?: 'Online certification program in ' . $course->title . ' from Intenext Solutions.'))
@section('og_image', $course->thumbnail ? asset('storage/' . $course->thumbnail) : '')

@php
$md = fn ($t) => \Illuminate\Support\Str::markdown($t, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
// The Buy Now button switches on by itself once the checkout route exists (next step).
$canBuy = \Illuminate\Support\Facades\Route::has('courses.certification.buy');
@endphp

@push('head')
@unless($course->has_content)
{{-- No real content yet: keep this page out of search results. --}}
<meta name="robots" content="noindex,follow">
@endunless
@endpush

@section('content')
<x-site.page-header :title="$course->title" :subtitle="$course->short_description"
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Certification Programs', '/courses/certification'], [$course->title, null]]">
    <x-slot:actions>
        @if($canBuy)
        <a href="{{ route('courses.certification.buy', $course->slug) }}" class="btn btn-light">
            Buy Now{{ $course->fee_label ? ' · ' . $course->fee_label : '' }}
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
        @else
        <span class="inline-flex items-center rounded-full border border-white/30 px-5 py-3 text-sm font-semibold text-white/85">Online enrolment opens soon</span>
        @endif
    </x-slot:actions>
</x-site.page-header>

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-3">

        <div class="space-y-10 lg:col-span-2">
            @if($course->thumbnail)
            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}"
                class="w-full rounded-2xl border border-slate-200/70 object-cover">
            @endif

            @if($course->overview)
            <div>
                <h2 class="text-2xl font-bold">Course overview</h2>
                <div class="prose-content mt-4">{!! $md($course->overview) !!}</div>
            </div>
            @endif

            @if(! empty($course->what_you_learn))
            <div>
                <h2 class="text-2xl font-bold">What you will learn</h2>
                <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach($course->what_you_learn as $item)
                    <li class="flex items-start gap-3 rounded-xl bg-surface p-4 text-sm font-medium text-ink/85">
                        <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>{{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if($course->syllabus)
            <div>
                <h2 class="text-2xl font-bold">Detailed syllabus</h2>
                <div class="prose-content mt-4">{!! $md($course->syllabus) !!}</div>
            </div>
            @endif

            @if(! empty($course->skills))
            <div>
                <h2 class="text-2xl font-bold">Skills you will gain</h2>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($course->skills as $skill)
                    <span class="rounded-full bg-accent-soft px-4 py-1.5 text-sm font-semibold text-accent">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            @unless($course->has_content)
            <p class="text-base leading-relaxed text-muted">The full details of this program are being added. Contact us if you would like to know more.</p>
            @endunless
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="card !p-6">
                <p class="eyebrow">Certification fee</p>
                <p class="mt-2 font-display text-3xl font-extrabold text-brand-deep">{{ $course->fee_label ?? 'To be announced' }}</p>
                @if($course->fee_note)<p class="mt-1 text-xs text-muted">{{ $course->fee_note }}</p>@endif

                <dl class="mt-5 space-y-3 text-sm">
                    @if($course->duration)
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Duration</dt>
                        <dd class="font-semibold text-brand-deep">{{ $course->duration }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Format</dt>
                        <dd class="font-semibold text-brand-deep">Online</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Certificate</dt>
                        <dd class="text-right font-semibold text-brand-deep">After you pass the assessment</dd>
                    </div>
                </dl>

                @if($canBuy)
                <a href="{{ route('courses.certification.buy', $course->slug) }}" class="btn btn-primary mt-6 w-full">Buy Now</a>
                @else
                <p class="mt-6 rounded-xl bg-surface p-3 text-center text-sm font-semibold text-muted">Online enrolment opens soon</p>
                @endif
            </div>

            <div class="card !p-6">
                <h2 class="text-lg font-bold">How it works</h2>
                <ol class="mt-4 space-y-2 text-sm text-ink/85">
                    <li>1. Register or log in and pay online</li>
                    <li>2. Study the learning material</li>
                    <li>3. Take the assessment</li>
                    <li>4. Download your certificate</li>
                </ol>
            </div>
        </aside>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="More programs" title="Other certification programs" :center="false" />
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($related as $item)
            @include('courses._card', ['course' => $item])
            @endforeach
        </div>
    </div>
</section>
@endif

<x-site.cta-band title="Questions before you enrol?" text="Write to us and our team will help."
    primaryLabel="Contact Us" primaryUrl="/contact" secondaryLabel="All Programs" secondaryUrl="/courses/certification" />
@endsection