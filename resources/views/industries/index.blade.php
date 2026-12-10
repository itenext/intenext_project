@extends('layouts.app')

@section('title', 'Industries We Serve | Intenext Solutions')
@section('meta_description', 'Intenext Solutions delivers software and digital solutions for education, healthcare, agriculture, retail, government, real estate, hospitality, manufacturing, startups and more across Bihar.')

@section('content')
<x-site.page-header title="Industries We Serve"
    subtitle="Technology and digital marketing solutions for organisations across sectors in Bihar."
    :breadcrumbs="[['Home', '/'], ['Industries', null]]" />

<section class="section">
    <div class="container-x">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($industries as $industry)
            <a href="{{ route('industries.show', $industry->slug) }}" class="card reveal group flex flex-col">
                @if($industry->image)
                <img src="{{ asset('storage/' . $industry->image) }}" alt="{{ $industry->name }}"
                    width="640" height="360" loading="lazy"
                    class="-mx-6 -mt-6 mb-5 aspect-[16/9] w-[calc(100%+3rem)] max-w-none rounded-t-2xl object-cover">
                @endif
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent-soft text-accent transition group-hover:bg-brand group-hover:text-white">
                    <i data-lucide="{{ $industry->icon ?: 'sparkles' }}" class="h-6 w-6"></i>
                </span>
                <h2 class="mt-5 text-xl font-bold">{{ $industry->name }}</h2>
                @if($industry->short_description)
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $industry->short_description }}</p>
                @endif
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                    Learn more <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                </span>
            </a>
            @empty
            <p class="text-muted md:col-span-2 lg:col-span-3">Industry information is being updated. Please check back soon.</p>
            @endforelse
        </div>
    </div>
</section>

<x-site.cta-band />
@endsection