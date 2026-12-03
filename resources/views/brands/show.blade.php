@extends('layouts.app')

@section('title', $brand->meta_title ?: $brand->name . ' | Intenext Solutions')
@section('meta_description', $brand->meta_description ?: ($brand->short_description ?: $brand->name . ' - ' . $brand->relationship_label . ' by Intenext Solutions.'))

@php
$safe = fn ($u) => filled($u) && \Illuminate\Support\Str::startsWith($u, ['http://', 'https://']);
$md = fn ($t) => \Illuminate\Support\Str::markdown($t, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
@endphp

@section('content')
<x-site.page-header :title="$brand->name" :subtitle="$brand->short_description"
    :breadcrumbs="[['Home', '/'], ['Brands & Initiatives', '/brands'], [$brand->name, null]]">
    @if($safe($brand->website_url))
    <x-slot:actions>
        <a href="{{ $brand->website_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-light">
            Visit Website <i data-lucide="external-link" class="h-4 w-4"></i>
        </a>
    </x-slot:actions>
    @endif
</x-site.page-header>

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-3">

        <div class="space-y-10 lg:col-span-2">
            @if($brand->description)
            <div class="prose-content">{!! $md($brand->description) !!}</div>
            @else
            <p class="text-base leading-relaxed text-muted">More details about {{ $brand->name }} will be added soon.</p>
            @endif

            @if($brand->media->isNotEmpty())
            <div>
                <h2 class="text-2xl font-bold">Gallery</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach($brand->media as $image)
                    <img src="{{ asset('storage/' . $image->path) }}"
                        alt="{{ $image->alt_text ?: $brand->name }}"
                        @if($image->width && $image->height) width="{{ $image->width }}" height="{{ $image->height }}" @endif
                    loading="lazy" class="w-full rounded-2xl border border-slate-200/70 object-cover">
                    @endforeach
                </div>
            </div>
            @endif

            @if($events->isNotEmpty())
            <div>
                <h2 class="text-2xl font-bold">Events</h2>
                <ul class="mt-5 space-y-3">
                    @foreach($events as $event)
                    <li>
                        <a href="/events/{{ $event->slug }}" class="card block !p-5">
                            <p class="font-semibold text-brand-deep">{{ $event->title }}</p>
                            @if($event->start_date)
                            <p class="mt-1 text-xs text-muted">{{ $event->start_date->format('d M Y') }}@if($event->venue) &middot; {{ $event->venue }}@endif</p>
                            @endif
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if($projects->isNotEmpty())
            <div>
                <h2 class="text-2xl font-bold">Related projects</h2>
                <ul class="mt-5 space-y-3">
                    @foreach($projects as $project)
                    <li>
                        <a href="{{ route('portfolio.show', $project->slug) }}" class="card block !p-5">
                            <p class="font-semibold text-brand-deep">{{ $project->title }}</p>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="card !p-6">
                @if($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }} logo"
                    width="80" height="80" class="h-20 w-20 rounded-xl object-contain">
                @endif
                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="font-semibold text-muted">Relationship with Intenext</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent">{{ $brand->relationship_label }}</span>
                        </dd>
                    </div>
                    @if($brand->category)
                    <div>
                        <dt class="font-semibold text-muted">Category</dt>
                        <dd class="mt-1 text-ink">{{ $brand->category }}</dd>
                    </div>
                    @endif
                </dl>
                @if($safe($brand->website_url))
                <a href="{{ $brand->website_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-6 w-full">Visit Website</a>
                @endif
            </div>
        </aside>
    </div>
</section>

<x-site.cta-band />
@endsection