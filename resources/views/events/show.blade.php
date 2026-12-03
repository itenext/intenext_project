@extends('layouts.app')

@section('title', $event->meta_title ?: $event->title . ' | Events | Intenext Solutions')
@section('meta_description', $event->meta_description ?: ($event->description ? \Illuminate\Support\Str::limit(strip_tags($event->description), 155) : $event->title))

@php
$safe = fn ($u) => filled($u) && \Illuminate\Support\Str::startsWith($u, ['http://', 'https://']);
@endphp

@push('head')
@if($event->start_date)
@php
$schema = array_filter([
'@context' => 'https://schema.org',
'@type' => 'Event',
'name' => $event->title,
'startDate' => $event->start_date->toIso8601String(),
'endDate' => $event->end_date?->toIso8601String(),
'description' => $event->description ? \Illuminate\Support\Str::limit(strip_tags($event->description), 300) : null,
'location' => $event->venue ? ['@type' => 'Place', 'name' => $event->venue, 'address' => $event->venue] : null,
'image' => $event->image ? asset('storage/' . $event->image) : null,
]);
@endphp
<script type="application/ld+json">
    {
        !!json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!
    }
</script>
@endif
@endpush

@section('content')
<x-site.page-header :title="$event->title"
    :breadcrumbs="[['Home', '/'], ['Events', '/events'], [$event->title, null]]">
    @if($safe($event->registration_url))
    <x-slot:actions>
        <a href="{{ $event->registration_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-light">
            Register <i data-lucide="external-link" class="h-4 w-4"></i>
        </a>
    </x-slot:actions>
    @endif
</x-site.page-header>

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-3">
        <div class="space-y-8 lg:col-span-2">
            @if($event->image)
            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                class="w-full rounded-2xl border border-slate-200/70 object-cover">
            @endif

            @if($event->description)
            <div class="prose-content">
                {!! \Illuminate\Support\Str::markdown($event->description, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
            @else
            <p class="text-muted">More details about this event will be added soon.</p>
            @endif
        </div>

        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="card !p-6">
                <h2 class="text-lg font-bold">Event details</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="font-semibold text-muted">Date</dt>
                        <dd class="mt-1 text-ink">
                            {{ $event->start_date ? $event->start_date->format('d M Y, h:i A') : 'To be announced' }}
                            @if($event->end_date) <br>to {{ $event->end_date->format('d M Y, h:i A') }} @endif
                        </dd>
                    </div>
                    @if($event->venue)
                    <div>
                        <dt class="font-semibold text-muted">Venue</dt>
                        <dd class="mt-1 text-ink">{{ $event->venue }}</dd>
                    </div>
                    @endif
                    @if($event->brand)
                    <div>
                        <dt class="font-semibold text-muted">Initiative</dt>
                        <dd class="mt-1"><a href="{{ route('brands.show', $event->brand->slug) }}" class="font-medium text-accent hover:underline">{{ $event->brand->name }}</a></dd>
                    </div>
                    @endif
                </dl>
                @if($safe($event->registration_url))
                <a href="{{ $event->registration_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-6 w-full">Register</a>
                @endif
            </div>
        </aside>
    </div>
</section>

<x-site.cta-band />
@endsection