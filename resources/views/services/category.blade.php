@extends('layouts.app')

@section('title', $category->meta_title ?: $category->name . ' | Intenext Solutions')
@section('meta_description', $category->meta_description ?: ($category->short_description ?: 'Explore ' . $category->name . ' from Intenext Solutions, a technology company in Patna, Bihar.'))

@section('content')
<x-site.page-header :title="$category->name" :subtitle="$category->short_description"
    :breadcrumbs="[['Home', '/'], ['Services', '/services'], [$category->name, null]]">
    <x-slot:actions>
        <a href="/get-a-quote" class="btn btn-light">Start Your Project</a>
    </x-slot:actions>
</x-site.page-header>

@if($category->description)
<section class="section pb-0">
    <div class="container-x">
        <div class="prose-content max-w-3xl">
            {!! \Illuminate\Support\Str::markdown($category->description, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
        </div>
    </div>
</section>
@endif

<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Services" :title="'What we offer in ' . $category->name" :center="false" />

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($category->services as $service)
            <a href="{{ route('services.show', [$category->slug, $service->slug]) }}" class="card reveal group flex flex-col">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-soft text-accent transition group-hover:bg-brand group-hover:text-white">
                    <i data-lucide="{{ $service->icon ?: ($category->icon ?: 'sparkles') }}" class="h-5 w-5"></i>
                </span>
                <h3 class="mt-4 text-lg font-bold">{{ $service->name }}</h3>
                @if($service->short_description)
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $service->short_description }}</p>
                @endif
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                    Learn more <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                </span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<x-site.cta-band :title="'Need ' . $category->name . '?'" />
@endsection