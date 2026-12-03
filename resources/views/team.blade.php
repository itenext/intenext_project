@extends('layouts.app')

@section('title', 'Our Team | Intenext Solutions')
@section('meta_description', 'Meet the people behind Intenext Solutions, a software and digital marketing company in Patna, Bihar.')

@push('head')
@if($team->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

@php
$safe = fn ($u) => filled($u) && \Illuminate\Support\Str::startsWith($u, ['http://', 'https://']);
@endphp

@section('content')
<x-site.page-header title="Our Team"
    subtitle="The people who design, build and grow with our clients."
    :breadcrumbs="[['Home', '/'], ['Our Team', null]]" />

<section class="section">
    <div class="container-x">
        @if($team->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">Our team will be introduced here soon.</p>
        @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($team as $member)
            <div class="card reveal text-center">
                @if($member->photo)
                <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                    width="112" height="112" loading="lazy" class="mx-auto h-28 w-28 rounded-full object-cover">
                @else
                <span class="mx-auto inline-flex h-28 w-28 items-center justify-center rounded-full bg-brand font-display text-3xl font-bold text-white">
                    {{ mb_substr($member->name, 0, 1) }}
                </span>
                @endif
                <h2 class="mt-4 text-lg font-bold">{{ $member->name }}</h2>
                @if($member->designation)
                <p class="text-sm font-medium text-accent">{{ $member->designation }}</p>
                @endif
                @if($member->bio)
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ $member->bio }}</p>
                @endif
                @if($safe($member->linkedin_url))
                <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                    class="mt-3 inline-block text-xs font-semibold text-brand hover:underline">LinkedIn</a>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection