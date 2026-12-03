@extends('layouts.app')

@section('title', 'Careers | Intenext Solutions')
@section('meta_description', 'Join Intenext Solutions in Patna, Bihar. Explore current openings in software development, digital marketing and design.')

@push('head')
@if($careers->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Careers"
    subtitle="Build your career with a Patna-based technology company."
    :breadcrumbs="[['Home', '/'], ['Careers', null]]" />

<section class="section">
    <div class="container-x">
        @if($careers->isEmpty())
        <div class="mx-auto max-w-xl text-center">
            <p class="text-muted">There are no open positions right now. Please check back soon, or write to us through the contact page.</p>
            <a href="/contact" class="btn btn-outline mt-6">Contact Us</a>
        </div>
        @else
        <div class="mx-auto max-w-4xl space-y-4">
            @foreach($careers as $career)
            <a href="{{ route('careers.show', $career->slug) }}" class="card reveal group flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold">{{ $career->title }}</h2>
                    <p class="mt-1 text-sm text-muted">
                        {{ collect([$career->department, $career->location, $career->employment_type, $career->experience])->filter()->implode(' · ') }}
                    </p>
                    @if($career->closing_date)
                    <p class="mt-1 text-xs text-muted">Apply by {{ $career->closing_date->format('d M Y') }}</p>
                    @endif
                </div>
                <span class="inline-flex items-center gap-2 text-sm font-semibold text-brand">
                    View &amp; apply <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                </span>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection