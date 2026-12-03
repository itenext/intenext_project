@extends('layouts.app')

@section('title', 'Our Clients | Intenext Solutions')
@section('meta_description', 'Organisations across Bihar that work with Intenext Solutions for software, websites and digital marketing.')

@push('head')
@if($clients->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

@php
$safe = fn ($u) => filled($u) && \Illuminate\Support\Str::startsWith($u, ['http://', 'https://']);
@endphp

@section('content')
<x-site.page-header title="Our Clients"
    subtitle="Organisations that trust Intenext Solutions with their technology and digital growth."
    :breadcrumbs="[['Home', '/'], ['Our Clients', null]]" />

<section class="section">
    <div class="container-x">
        @if($clients->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">Our client list will be published here soon.</p>
        @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach($clients as $client)
            @php $tag = $safe($client->website_url) ? 'a' : 'div'; @endphp
            <{{ $tag }} @if($tag==='a' ) href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer" @endif
                class="card reveal flex h-36 flex-col items-center justify-center text-center !p-5">
                @if($client->logo)
                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"
                    loading="lazy" class="max-h-16 w-auto max-w-full object-contain">
                @else
                <span class="text-sm font-semibold text-brand">{{ $client->name }}</span>
                @endif
                @if($client->industry)
                <span class="mt-3 text-xs text-muted">{{ $client->industry->name }}</span>
                @endif
            </{{ $tag }}>
            @endforeach
        </div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection