@extends('layouts.app')

@section('title', 'Our Services | Intenext Solutions')
@section('meta_description', 'Software development, website and e-commerce development, digital marketing, branding, communication automation and e-governance solutions from Intenext Solutions, Patna.')

@section('content')
<x-site.page-header title="Our Services"
    subtitle="Complete digital solutions under one roof: software, websites, marketing, branding, automation and e-governance."
    :breadcrumbs="[['Home', '/'], ['Services', null]]" />

<section class="section">
    <div class="container-x space-y-16">
        @forelse($categories as $category)
        <div id="{{ $category->slug }}" class="reveal grid gap-8 lg:grid-cols-3">
            <div>
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand text-white">
                    <i data-lucide="{{ $category->icon ?: 'sparkles' }}" class="h-6 w-6"></i>
                </span>
                <h2 class="mt-5 text-2xl font-bold">
                    <a href="{{ route('services.category', $category->slug) }}" class="transition hover:text-accent">{{ $category->name }}</a>
                </h2>
                @if($category->short_description)
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ $category->short_description }}</p>
                @endif
                <a href="{{ route('services.category', $category->slug) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                    View all <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-2">
                @foreach($category->services as $service)
                <a href="{{ route('services.show', [$category->slug, $service->slug]) }}"
                    class="card group flex items-center justify-between gap-3 !p-5">
                    <span class="text-sm font-semibold text-brand-deep">{{ $service->name }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 text-accent transition group-hover:translate-x-1"></i>
                </a>
                @endforeach
            </div>
        </div>
        @empty
        <p class="text-center text-muted">Our services are being updated. Please check back soon.</p>
        @endforelse
    </div>
</section>

<x-site.cta-band />
@endsection