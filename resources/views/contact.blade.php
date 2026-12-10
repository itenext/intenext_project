@extends('layouts.app')

@section('title', 'Contact Intenext Solutions | Patna, Bihar')
@section('meta_description', 'Contact Intenext Solutions in Patna, Bihar for software development, website development, digital marketing and IT solutions.')

@php
$wa = preg_replace('/\D/', '', (string) config('intenext.whatsapp'));

// Only a genuine Google Maps URL is accepted for the iframe. Anything else falls back to the address.
$embed = (string) config('intenext.map_embed');
$mapSrc = \Illuminate\Support\Str::startsWith($embed, 'https://www.google.com/maps/')
? $embed
: 'https://www.google.com/maps?q=' . urlencode(config('intenext.address')) . '&output=embed';
$directions = 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode(config('intenext.address'));
@endphp

@push('head')
@php
$schema = array_filter([
'@context' => 'https://schema.org',
'@type' => 'ProfessionalService',
'name' => config('intenext.name'),
'url' => url('/'),
'image' => asset('images/logo/intenext-logo.webp'),
'telephone' => config('intenext.phone'),
'email' => config('intenext.email'),
'address' => [
'@type' => 'PostalAddress',
'streetAddress' => config('intenext.address'),
'addressLocality' => 'Patna',
'addressRegion' => 'Bihar',
'addressCountry' => 'IN',
],
'geo' => [
'@type' => 'GeoCoordinates',
'latitude' => config('intenext.geo.lat'),
'longitude' => config('intenext.geo.lng'),
],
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
<x-site.page-header title="Contact Us"
    subtitle="Tell us about your project. We work with organisations across all 38 districts of Bihar."
    :breadcrumbs="[['Home', '/'], ['Contact', null]]" />

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-5">

        <div class="space-y-4 lg:col-span-2">
            <div class="card flex gap-4 !p-5">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="map-pin" class="h-5 w-5"></i>
                </span>
                <div>
                    <p class="font-semibold text-brand-deep">Address</p>
                    <p class="mt-1 text-sm text-muted">{{ config('intenext.address') }}</p>
                </div>
            </div>

            @if(config('intenext.phone'))
            <div class="card flex gap-4 !p-5">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="phone" class="h-5 w-5"></i>
                </span>
                <div>
                    <p class="font-semibold text-brand-deep">Phone</p>
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', config('intenext.phone')) }}" class="mt-1 block text-sm text-muted hover:text-brand">{{ config('intenext.phone') }}</a>
                </div>
            </div>
            @endif

            @if(config('intenext.email'))
            <div class="card flex gap-4 !p-5">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="mail" class="h-5 w-5"></i>
                </span>
                <div>
                    <p class="font-semibold text-brand-deep">Email</p>
                    <a href="mailto:{{ config('intenext.email') }}" class="mt-1 block break-all text-sm text-muted hover:text-brand">{{ config('intenext.email') }}</a>
                </div>
            </div>
            @endif

            @if($wa)
            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline w-full">
                <i data-lucide="message-circle" class="h-4 w-4"></i> Chat on WhatsApp
            </a>
            @endif
        </div>

        <div class="lg:col-span-3">
            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-2xl font-bold">Send us a message</h2>
                <p class="mb-6 mt-2 text-sm text-muted">Fields marked * are required.</p>
                <x-form.enquiry-form :action="route('contact.store')" :groups="$groups"
                    :districts="$districts" :budgets="$budgets" submit-label="Send Message" />
            </div>
        </div>
    </div>
</section>

<section class="bg-surface">
    <div class="container-x section">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-ui.section-heading eyebrow="Find Us" title="Visit our office" :center="false" />
            <a href="{{ $directions }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                <i data-lucide="map-pin" class="h-4 w-4"></i> Get Directions
            </a>
        </div>

        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
            <iframe src="{{ $mapSrc }}"
                title="Map showing the location of {{ config('intenext.name') }}"
                class="block h-80 w-full sm:h-96 lg:h-[28rem]"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
@endsection