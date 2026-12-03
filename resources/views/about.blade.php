@extends('layouts.app')

@section('title', 'About Intenext Solutions | Technology Company in Patna, Bihar')
@section('meta_description', 'Intenext Solutions is a technology and digital transformation company in Patna, Bihar, established in 2013, helping businesses, institutions and organisations with software and digital marketing.')

@section('content')
<x-site.page-header title="About Intenext Solutions" :subtitle="config('intenext.positioning')"
    :breadcrumbs="[['Home', '/'], ['About Us', null]]" />

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-2">
        <div class="reveal">
            <p class="eyebrow">Who We Are</p>
            <h2 class="mt-3 text-3xl font-bold sm:text-4xl">{{ config('intenext.statement') }}</h2>
            <p class="mt-5 text-base leading-relaxed text-muted sm:text-lg">{{ $aboutText }}</p>
        </div>

        <div class="reveal grid gap-4 sm:grid-cols-2">
            <div class="card">
                <p class="eyebrow">Established</p>
                <p class="mt-2 font-display text-3xl font-extrabold text-brand-deep">{{ config('intenext.established') }}</p>
            </div>
            <div class="card">
                <p class="eyebrow">Headquarters</p>
                <p class="mt-2 font-display text-xl font-bold text-brand-deep">Patna, Bihar</p>
            </div>
            <div class="card sm:col-span-2">
                <p class="eyebrow">{{ config('intenext.tagline') }}</p>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Technology to build with, creativity to stand out, and growth as the measure of everything we deliver.
                </p>
            </div>
        </div>
    </div>
</section>

@if($stats->isNotEmpty())
<section class="border-y border-slate-200/70 bg-surface">
    <div class="container-x flex flex-wrap items-center justify-center gap-x-20 gap-y-8 py-10 text-center">
        @foreach($stats as $stat)
        <div class="reveal">
            <p class="font-display text-4xl font-extrabold text-brand sm:text-5xl">
                <span data-count="{{ $stat->display_value }}">{{ $stat->display_value }}</span>{{ $stat->suffix }}
            </p>
            <p class="mt-1 text-sm font-medium text-muted">{{ $stat->label }}</p>
        </div>
        @endforeach
    </div>
</section>
@endif

<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Our Purpose" title="Mission and approach" />

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <div class="card reveal">
                <h3 class="text-lg font-bold">Our Mission</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">
                    To empower businesses, educational institutions, government organisations, startups and enterprises with innovative technology, software solutions and digital marketing services.
                </p>
            </div>
            <div class="card reveal">
                <h3 class="text-lg font-bold">Our Aim</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">
                    To be a trusted technology and digital transformation company across Bihar, building a stronger digital future for the state.
                </p>
            </div>
            <div class="card reveal">
                <h3 class="text-lg font-bold">Who We Serve</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">
                    Organisations in all 38 districts of Bihar, with a special focus on Patna.
                </p>
            </div>
        </div>
    </div>
</section>

@if($serviceCategories->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="What We Do" title="Six areas of expertise" />

        <div class="mt-10 flex flex-wrap justify-center gap-3">
            @foreach($serviceCategories as $category)
            <a href="{{ route('services.category', $category->slug) }}"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-brand transition hover:border-brand hover:bg-brand hover:text-white">
                <i data-lucide="{{ $category->icon ?: 'sparkles' }}" class="h-4 w-4"></i>{{ $category->name }}
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($team->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Our Team" title="The people behind Intenext" />

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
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
                <h3 class="mt-4 text-lg font-bold">{{ $member->name }}</h3>
                @if($member->designation)
                <p class="text-sm font-medium text-accent">{{ $member->designation }}</p>
                @endif
                @if($member->bio)
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ $member->bio }}</p>
                @endif
                @if(filled($member->linkedin_url) && \Illuminate\Support\Str::startsWith($member->linkedin_url, ['http://', 'https://']))
                <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                    class="mt-3 inline-block text-xs font-semibold text-brand hover:underline">LinkedIn</a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<x-site.cta-band />
@endsection