@extends('layouts.app')

@section('title', 'Intenext Solutions | Software & Digital Marketing Company in Patna, Bihar')
@section('meta_description', 'Intenext Solutions is a Patna-based software development, IT solutions and digital marketing company, serving businesses, institutions and organisations across Bihar since 2013.')

@push('head')
    @php
        $schema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('intenext.name'),
            'url' => url('/'),
            'logo' => asset('images/logo/intenext-logo.webp'),
            'foundingDate' => (string) config('intenext.established'),
            'slogan' => config('intenext.tagline'),
            'email' => config('intenext.email'),
            'telephone' => config('intenext.phone'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Patna',
                'addressRegion' => 'Bihar',
                'addressCountry' => 'IN',
            ],
            'sameAs' => array_values(array_filter(config('intenext.social'))) ?: null,
        ]);
    @endphp
    <script type="application/ld+json">
                    {
                        !!json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!
                    }
                </script>
@endpush

@include('home._hscroll')
@section('content')
    @include('home.hero')
    @include('home.brands')
    @include('home.services')
    @include('home.creative')
    @include('home.industries')
    @include('home.portfolio')
    @include('home.courses')
    @include('home.cyber-awareness')
    @include('home.documentaries')
    @include('home.training-batches')
    @include('home.careers')
    <!-- @include('home.stats') -->
    <!-- @include('home.about') -->
    @include('home.why-choose')
    @include('home.clients')
    @include('home.testimonials')
    @include('home.insights')
    @include('home.cta')
@endsection