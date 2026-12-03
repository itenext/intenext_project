@extends('layouts.app')

@section('title', $blog->meta_title ?: $blog->title . ' | Intenext Solutions')
@section('meta_description', $blog->meta_description ?: ($blog->excerpt ? \Illuminate\Support\Str::limit(strip_tags($blog->excerpt), 155) : $blog->title))

@push('head')
@php
$schema = array_filter([
'@context' => 'https://schema.org',
'@type' => 'Article',
'headline' => $blog->title,
'datePublished' => $blog->published_at->toIso8601String(),
'dateModified' => $blog->updated_at->toIso8601String(),
'image' => $blog->featured_image ? asset('storage/' . $blog->featured_image) : null,
'author' => $blog->author ? ['@type' => 'Person', 'name' => $blog->author->name] : null,
'publisher' => [
'@type' => 'Organization',
'name' => config('intenext.name'),
'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo/intenext-logo.webp')],
],
'mainEntityOfPage' => url()->current(),
]);
@endphp
<script type="application/ld+json">
    {
        !!json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!
    }
</script>
@endpush

@section('content')
<x-site.page-header :title="$blog->title"
    :breadcrumbs="[['Home', '/'], ['Blog', '/blog'], [\Illuminate\Support\Str::limit($blog->title, 40), null]]">
    <x-slot:actions>
        <p class="text-sm text-white/75">
            @if($blog->category){{ $blog->category->name }} &middot; @endif
            {{ $blog->published_at->format('d M Y') }}
            @if($blog->author) &middot; By {{ $blog->author->name }}@endif
        </p>
    </x-slot:actions>
</x-site.page-header>

<article class="section">
    <div class="container-x">
        <div class="mx-auto max-w-3xl">
            @if($blog->featured_image)
            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}"
                class="mb-10 w-full rounded-2xl border border-slate-200/70 object-cover">
            @endif

            <div class="prose-content">
                {!! \Illuminate\Support\Str::markdown($blog->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
        </div>
    </div>
</article>

@if($related->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Keep reading" title="Related articles" :center="false" />
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($related as $item)
            <a href="{{ route('blog.show', $item->slug) }}" class="card group">
                <p class="text-xs font-medium text-muted">{{ $item->published_at->format('d M Y') }}</p>
                <h3 class="mt-2 text-lg font-bold">{{ $item->title }}</h3>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<x-site.cta-band />
@endsection