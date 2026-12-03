@extends('layouts.app')

@section('title', 'Events & Initiatives | Intenext Solutions')
@section('meta_description', 'Upcoming and past events and initiatives organised or supported by Intenext Solutions in Bihar.')

@push('head')
@if($upcoming->isEmpty() && $past->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

<!-- // @php
// $card = function ($event) {
// return $event;
// };
// @endphp -->

@section('content')
<x-site.page-header title="Events & Initiatives"
    subtitle="Events and initiatives we organise, support or take part in."
    :breadcrumbs="[['Home', '/'], ['Events', null]]" />

<section class="section">
    <div class="container-x space-y-16">

        @if($upcoming->isEmpty() && $past->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">Our events will be listed here soon.</p>
        @endif

        @if($upcoming->isNotEmpty())
        <div>
            <x-ui.section-heading eyebrow="Upcoming" title="Upcoming events" :center="false" />
            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($upcoming as $event)
                @include('events._card', ['event' => $event])
                @endforeach
            </div>
        </div>
        @endif

        @if($past->isNotEmpty())
        <div>
            <x-ui.section-heading eyebrow="Past" title="Past events" :center="false" />
            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($past as $event)
                @include('events._card', ['event' => $event])
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection