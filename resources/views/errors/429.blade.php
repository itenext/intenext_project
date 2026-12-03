@extends('layouts.app')

@section('title', 'Too Many Requests | Intenext Solutions')

@push('head')
<meta name="robots" content="noindex">
@endpush

@section('content')
<section class="section">
    <div class="container-x text-center">
        <p class="eyebrow">Error 429</p>
        <h1 class="mt-3 text-4xl font-extrabold sm:text-5xl">Too many attempts</h1>
        <p class="mx-auto mt-5 max-w-xl text-base text-muted sm:text-lg">
            You have submitted this form several times in a short while. Please wait a few minutes and try again.
        </p>
        <div class="mt-8">
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</section>
@endsection