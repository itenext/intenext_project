@extends('layouts.app')

@section('title', 'Our Team | Intenext Solutions')
@section('meta_description', 'Meet the people behind Intenext Solutions, a software and digital marketing company in Patna, Bihar.')

@push('head')
    @if($team->isEmpty())
        <meta name="robots" content="noindex,follow">
    @endif
@endpush

@section('content')
    <x-site.page-header title="Our Team" subtitle="The people who design, build and grow with our clients."
        :breadcrumbs="[['Home', '/'], ['Our Team', null]]" />

    <section class="section">
        <div class="container-x">
            @if($team->isEmpty())
                <p class="mx-auto max-w-xl text-center text-muted">Our team will be introduced here soon.</p>
            @else
                @include('team._members', ['team' => $team])
            @endif
        </div>
    </section>

    <x-site.cta-band />
@endsection