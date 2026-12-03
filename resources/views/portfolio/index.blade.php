@extends('layouts.app')

@section('title', 'Our Portfolio | Intenext Solutions')
@section('meta_description', 'Explore software, website, digital marketing and e-governance projects delivered by Intenext Solutions for organisations across Bihar.')

@push('head')
@if($projects->isEmpty() && ! $selected)
{{-- Nothing to show yet: keep this page out of search results. --}}
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Our Portfolio"
    subtitle="Selected projects delivered for businesses, institutions and organisations."
    :breadcrumbs="[['Home', '/'], ['Portfolio', null]]" />

<section class="section">
    <div class="container-x">

        @if($categories->isNotEmpty())
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('portfolio.index') }}"
                class="rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $selected ? 'border-slate-200 bg-white text-brand hover:border-brand' : 'border-brand bg-brand text-white' }}">
                All
            </a>
            @foreach($categories as $category)
            <a href="{{ route('portfolio.index', ['category' => $category->slug]) }}"
                class="rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $selected === $category->slug ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>
        @endif

        @if($projects->isEmpty())
        <p class="mx-auto mt-12 max-w-xl text-center text-muted">
            Our portfolio is being prepared. Please check back soon, or get in touch to discuss your project.
        </p>
        @else
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($projects as $project)
            <a href="{{ route('portfolio.show', $project->slug) }}" class="card reveal group overflow-hidden !p-0">
                @if($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                    width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                @else
                <div class="aspect-[16/10] w-full bg-hero"></div>
                @endif
                <div class="p-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-accent">
                        {{ collect([$project->category?->name, $project->industry?->name])->filter()->implode(' · ') }}
                    </p>
                    <h2 class="mt-2 text-lg font-bold">{{ $project->title }}</h2>
                    @if($project->short_description)
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $project->short_description }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-12">{{ $projects->links() }}</div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection