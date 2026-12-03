@extends('layouts.app')

@section('title', ($page?->meta_title ?: ($page?->title ?? $fallbackTitle)) . ' | Intenext Solutions')
@section('meta_description', $page?->meta_description ?: ($page?->summary ?: $fallbackTitle . ' of Intenext Solutions.'))

@php
$hasContent = $page && filled($page->content);
@endphp

@push('head')
@unless($hasContent)
<meta name="robots" content="noindex,follow">
@endunless
@endpush

@section('content')
<x-site.page-header :title="$page?->title ?? $fallbackTitle"
    :breadcrumbs="[['Home', '/'], [$page?->title ?? $fallbackTitle, null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-3xl">
            @if($hasContent)
            <div class="prose-content">
                {!! \Illuminate\Support\Str::markdown($page->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
            </div>
            <p class="mt-10 text-xs text-muted">Last updated: {{ $page->updated_at->format('d M Y') }}</p>
            @else
            <p class="text-center text-muted">This page is being prepared. For any questions, please contact us.</p>
            <div class="mt-6 text-center"><a href="/contact" class="btn btn-outline">Contact Us</a></div>
            @endif
        </div>
    </div>
</section>
@endsection