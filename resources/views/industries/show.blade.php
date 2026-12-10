@extends('layouts.app')

@section('title', $industry->meta_title ?: 'Software & Digital Solutions for ' . $industry->name . ' | Intenext Solutions')
@section('meta_description', $industry->meta_description ?: ($industry->short_description ?: 'Intenext Solutions works with organisations in the ' . $industry->name . ' sector across Bihar.'))
@section('og_image', $industry->image ? asset('storage/' . $industry->image) : '')

@push('head')
@if($industry->image)
<img src="{{ asset('storage/' . $industry->image) }}" alt="{{ $industry->name }}"
    class="mb-8 aspect-[21/9] w-full max-w-4xl rounded-2xl border border-slate-200/70 object-cover">
@endif
@if(blank($industry->description))
{{-- No real content yet: keep this page out of search results until it is written. --}}
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header :title="$industry->name" :subtitle="$industry->short_description"
    :breadcrumbs="[['Home', '/'], ['Industries', '/industries'], [$industry->name, null]]">
    <x-slot:actions>
        <a href="/get-a-quote" class="btn btn-light">Discuss Your Project</a>
    </x-slot:actions>
</x-site.page-header>

<section class="section">
    <div class="container-x">
        @if($industry->description)
        <div class="prose-content max-w-3xl">
            {!! \Illuminate\Support\Str::markdown($industry->description, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
        </div>
        @else
        <p class="max-w-3xl text-base leading-relaxed text-muted">
            Intenext Solutions works with organisations in the {{ $industry->name }} sector. Tell us about your requirements and we will suggest the right solution.
        </p>
        @endif
    </div>
</section>

@if($projects->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Portfolio" :title="'Our work in ' . $industry->name" :center="false" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($projects as $project)
            <a href="/portfolio/{{ $project->slug }}" class="card reveal group">
                @if($project->category)<p class="eyebrow">{{ $project->category->name }}</p>@endif
                <h3 class="mt-2 text-lg font-bold">{{ $project->title }}</h3>
                @if($project->short_description)
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $project->short_description }}</p>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($clients->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Clients" :title="'Organisations we have worked with in ' . $industry->name" :center="false" />
        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach($clients as $client)
            <div class="flex h-24 items-center justify-center rounded-2xl border border-slate-200/70 bg-white p-4">
                @if($client->logo)
                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" loading="lazy" class="max-h-14 w-auto max-w-full object-contain">
                @else
                <span class="text-center text-sm font-semibold text-brand">{{ $client->name }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($serviceCategories->isNotEmpty())
<section class="section {{ $clients->isNotEmpty() ? 'bg-surface' : '' }}">
    <div class="container-x">
        <x-ui.section-heading eyebrow="How we can help" title="Explore our services" :center="false" />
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