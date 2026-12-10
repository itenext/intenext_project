@extends('layouts.app')

@section('title', 'Areas We Serve in Bihar | Intenext Solutions')
@section('meta_description', 'Intenext Solutions serves businesses, institutions and organisations across Bihar from its base in Patna.')

@push('head')
@if($locations->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Areas We Serve in Bihar"
    subtitle="Based in Patna, working with organisations across Bihar."
    :breadcrumbs="[['Home', '/'], ['Locations', null]]" />

<section class="section">
    <div class="container-x">
        @if($locations->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">Our location pages will be published here soon.</p>
        @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($locations as $location)
            <a href="{{ route('locations.show', $location->slug) }}" class="card reveal group flex items-center justify-between gap-3 !p-5">
                <span class="text-sm font-semibold text-brand-deep">{{ $location->name }}</span>
                <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 text-accent transition group-hover:translate-x-1"></i>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection