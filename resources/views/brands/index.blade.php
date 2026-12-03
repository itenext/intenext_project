@extends('layouts.app')

@section('title', 'Trusted Brands & Digital Initiatives | Intenext Solutions')
@section('meta_description', 'Brands, platforms and digital initiatives owned, built, supported or partnered with by Intenext Solutions, Patna.')

@push('head')
@if($brands->isEmpty() && ! $selected)
{{-- Nothing to show yet: keep this page out of search results. --}}
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Trusted Brands & Digital Initiatives"
    subtitle="Platforms and initiatives that Intenext owns, builds, supports or partners with. Each is shown with its actual relationship to us."
    :breadcrumbs="[['Home', '/'], ['Brands & Initiatives', null]]" />

<section class="section">
    <div class="container-x">

        @if(count($types) > 1)
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('brands.index') }}"
                class="rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $selected ? 'border-slate-200 bg-white text-brand hover:border-brand' : 'border-brand bg-brand text-white' }}">
                All
            </a>
            @foreach($types as $value => $label)
            <a href="{{ route('brands.index', ['type' => $value]) }}"
                class="rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $selected === $value ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>
        @endif

        @if($brands->isEmpty())
        <p class="mx-auto mt-12 max-w-xl text-center text-muted">
            Our brands and digital initiatives will be listed here soon.
        </p>
        @else
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($brands as $brand)
            <a href="{{ route('brands.show', $brand->slug) }}" class="card reveal group flex flex-col">
                @if($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }} logo"
                    width="64" height="64" loading="lazy" class="h-16 w-16 rounded-xl object-contain">
                @else
                <span class="inline-flex h-16 w-16 items-center justify-center rounded-xl bg-brand font-display text-2xl font-bold text-white">
                    {{ mb_substr($brand->name, 0, 1) }}
                </span>
                @endif

                <span class="mt-4 inline-flex w-fit rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent">
                    {{ $brand->relationship_label }}
                </span>
                <h2 class="mt-3 text-xl font-bold">{{ $brand->name }}</h2>
                @if($brand->category)
                <p class="text-xs font-medium text-muted">{{ $brand->category }}</p>
                @endif
                @if($brand->short_description)
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ $brand->short_description }}</p>
                @endif
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                    View details <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                </span>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection