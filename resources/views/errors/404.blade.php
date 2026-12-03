@extends('layouts.app')

@section('title', 'Page Not Found | Intenext Solutions')

@push('head')
<meta name="robots" content="noindex">
@endpush

@section('content')
<section class="section">
    <div class="container-x text-center">
        <p class="eyebrow">Error 404</p>
        <h1 class="mt-3 text-4xl font-extrabold sm:text-5xl">This page could not be found</h1>
        <p class="mx-auto mt-5 max-w-xl text-base text-muted sm:text-lg">
            The page you are looking for may have moved or no longer exists. Here are a few places to continue from.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
            <a href="/services" class="btn btn-outline">Our Services</a>
            <a href="/contact" class="btn btn-outline">Contact Us</a>
        </div>
    </div>
</section>
@endsection