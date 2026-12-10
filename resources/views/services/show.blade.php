@extends('layouts.app')

@section('title', $service->meta_title ?: $service->name . ' | ' . $category->name . ' | Intenext Solutions')
@section('meta_description', $service->meta_description ?: ($service->short_description ?: $service->name . ' from Intenext Solutions, a Patna-based technology company serving businesses across Bihar.'))
@section('og_image', $service->image ? asset('storage/' . $service->image) : '')

@push('head')
@if(blank($service->description) && blank($service->features))
{{-- No real content yet: keep this page out of search results until it is written. --}}
<meta name="robots" content="noindex,follow">
@endif

@php
$schema = array_filter([
'@context' => 'https://schema.org',
'@type' => 'Service',
'name' => $service->name,
'serviceType' => $category->name,
'description' => $service->short_description,
'url' => url()->current(),
'provider' => ['@type' => 'Organization', 'name' => config('intenext.name'), 'url' => url('/')],
'areaServed' => ['@type' => 'State', 'name' => 'Bihar'],
]);
@endphp
<script type="application/ld+json">
    {
        !!json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!
    }
</script>
@endpush

@section('content')
<x-site.page-header :title="$service->name" :subtitle="$service->short_description"
    :breadcrumbs="[['Home', '/'], ['Services', '/services'], [$category->name, route('services.category', $category->slug)], [$service->name, null]]">
    <x-slot:actions>
        <a href="/get-a-quote?service={{ $service->slug }}" class="btn btn-light">
            Enquire About This Service <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
    </x-slot:actions>
</x-site.page-header>

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-3">

        <div class="lg:col-span-2">
            @if($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}"
                class="mb-8 w-full rounded-2xl border border-slate-200/70 object-cover">
            @endif
            @if($service->description)
            <div class="prose-content">
                {!! \Illuminate\Support\Str::markdown($service->description, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
            @else
            <p class="text-base leading-relaxed text-muted">
                Detailed information about {{ $service->name }} is being added. In the meantime, tell us what you need and our team will respond with the right approach.
            </p>
            @endif

            @if(! empty($service->features))
            <h2 class="mt-10 text-2xl font-bold">Key features</h2>
            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach($service->features as $feature)
                <li class="flex items-start gap-3 rounded-xl bg-surface p-4 text-sm font-medium text-ink/85">
                    <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>{{ $feature }}
                </li>
                @endforeach
            </ul>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="card !p-6">
                <h2 class="text-lg font-bold">Interested in {{ $service->name }}?</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">Share your requirement and we will get back to you.</p>
                <a href="/get-a-quote?service={{ $service->slug }}" class="btn btn-primary mt-5 w-full">Send an Enquiry</a>
            </div>

            @if($siblings->isNotEmpty())
            <div class="card !p-6">
                <h2 class="text-lg font-bold">More in {{ $category->name }}</h2>
                <ul class="mt-4 space-y-1">
                    @foreach($siblings as $sibling)
                    <li>
                        <a href="{{ route('services.show', [$category->slug, $sibling->slug]) }}"
                            class="block rounded-lg px-3 py-2 text-sm font-medium text-ink/80 transition hover:bg-surface hover:text-brand">
                            {{ $sibling->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </aside>
    </div>
</section>

<x-site.cta-band :title="'Ready to get started with ' . $service->name . '?'" />
@endsection