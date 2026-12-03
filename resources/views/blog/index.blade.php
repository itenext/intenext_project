@extends('layouts.app')

@section('title', 'Blog & Insights | Intenext Solutions')
@section('meta_description', 'Insights on software development, digital marketing and technology for businesses in Bihar, from Intenext Solutions.')

@push('head')
@if($blogs->isEmpty() && ! $selected)
{{-- Nothing to show yet: keep this page out of search results. --}}
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Blog & Insights"
    subtitle="Practical thinking on software, digital marketing and technology for Bihar."
    :breadcrumbs="[['Home', '/'], ['Blog', null]]" />

<section class="section">
    <div class="container-x">

        @if($categories->isNotEmpty())
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('blog.index') }}"
                class="rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $selected ? 'border-slate-200 bg-white text-brand hover:border-brand' : 'border-brand bg-brand text-white' }}">All</a>
            @foreach($categories as $category)
            <a href="{{ route('blog.index', ['category' => $category->slug]) }}"
                class="rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $selected === $category->slug ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>
        @endif

        @if($blogs->isEmpty())
        <p class="mx-auto mt-12 max-w-xl text-center text-muted">Our first articles will be published here soon.</p>
        @else
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($blogs as $blog)
            <a href="{{ route('blog.show', $blog->slug) }}" class="card reveal group overflow-hidden !p-0">
                @if($blog->featured_image)
                <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}"
                    width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                @else
                <div class="aspect-[16/10] w-full bg-hero"></div>
                @endif
                <div class="p-6">
                    <p class="text-xs font-medium text-muted">
                        @if($blog->category)<span class="text-accent">{{ $blog->category->name }}</span> &middot; @endif
                        {{ $blog->published_at->format('d M Y') }}
                    </p>
                    <h2 class="mt-2 text-lg font-bold">{{ $blog->title }}</h2>
                    @if($blog->excerpt)
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($blog->excerpt, 130) }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-12">{{ $blogs->links() }}</div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection