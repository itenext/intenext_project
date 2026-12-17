@extends('layouts.app')

@section('title', 'About Intenext Solutions | Technology Company in Patna, Bihar')
@section('meta_description', 'Intenext Solutions is a technology and digital transformation company in Patna, Bihar, established in 2013, helping businesses, institutions and organisations with software and digital marketing.')

@section('content')
    <x-site.page-header title="About Intenext Solutions" :subtitle="config('intenext.positioning')" :breadcrumbs="[['Home', '/'], ['About Us', null]]" />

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
                    <p class="mt-2 font-display text-3xl font-extrabold text-brand-deep">
                        {{ config('intenext.established') }}
                    </p>
                </div>
                <div class="card">
                    <p class="eyebrow">Headquarters</p>
                    <p class="mt-2 font-display text-xl font-bold text-brand-deep">Patna, Bihar</p>
                </div>
                <div class="card sm:col-span-2">
                    <p class="eyebrow">{{ config('intenext.tagline') }}</p>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Technology to build with, creativity to stand out, and growth as the measure of everything we
                        deliver.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            <x-ui.section-heading eyebrow="Our Purpose" title="Mission and approach" />

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="card reveal">
                    <h3 class="text-lg font-bold">Our Mission</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $mission }}</p>
                </div>
                <div class="card reveal">
                    <h3 class="text-lg font-bold">Our Aim</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $aim }}</p>
                </div>
                <div class="card reveal">
                    <h3 class="text-lg font-bold">Who We Serve</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $serves }}</p>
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

                <div class="mt-12">
                    @include('team._members', ['team' => $team])
                </div>
            </div>
        </section>
    @endif

    <x-site.cta-band />
@endsection