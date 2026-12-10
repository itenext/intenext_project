@extends('layouts.app')

@section('title', $location->meta_title ?: 'Software & Digital Marketing in ' . $location->name . ' | Intenext Solutions')
@section('meta_description', $location->meta_description ?: ($location->introduction ? \Illuminate\Support\Str::limit(strip_tags($location->introduction), 155) : 'Intenext Solutions serves businesses and organisations in ' . $location->name . ', Bihar.'))

@push('head')
@if(mb_strlen(strip_tags((string) $location->content)) < \App\Http\Controllers\SitemapController::MIN_CHARS)
    <meta name="robots" content="noindex,follow">
    @endif
    @endpush

    @section('content')
    <x-site.page-header :title="'Serving ' . $location->name" :subtitle="$location->introduction"
        :breadcrumbs="[['Home', '/'], ['Locations', '/locations'], [$location->name, null]]">
        <x-slot:actions>
            <a href="/get-a-quote" class="btn btn-light">Discuss Your Project</a>
        </x-slot:actions>
    </x-site.page-header>

    <section class="section">
        <div class="container-x">
            <div class="prose-content max-w-3xl">
                {!! \Illuminate\Support\Str::markdown($location->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
        </div>
    </section>

    @if($serviceCategories->isNotEmpty())
    <section class="section bg-surface">
        <div class="container-x">
            <x-ui.section-heading eyebrow="Our Services" title="What we offer" :center="false" />
            <div class="mt-8 flex flex-wrap gap-3">
                @foreach($serviceCategories as $category)
                <a href="{{ route('services.category', $category->slug) }}"
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-brand transition hover:border-brand hover:bg-brand hover:text-white">
                    <i data-lucide="{{ $category->icon ?: 'sparkles' }}" class="h-4 w-4"></i>{{ $category->name }}
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <x-site.cta-band />
    @endsection