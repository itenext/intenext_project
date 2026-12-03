@extends('layouts.app')

@section('title', $project->meta_title ?: $project->title . ' | Portfolio | Intenext Solutions')
@section('meta_description', $project->meta_description ?: ($project->short_description ?: $project->title . ', a project by Intenext Solutions.'))

@php
$safe = fn ($u) => filled($u) && \Illuminate\Support\Str::startsWith($u, ['http://', 'https://']);
$md = fn ($t) => \Illuminate\Support\Str::markdown($t, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
@endphp

@section('content')
<x-site.page-header :title="$project->title" :subtitle="$project->short_description"
    :breadcrumbs="[['Home', '/'], ['Portfolio', '/portfolio'], [$project->title, null]]">
    @if($safe($project->project_url))
    <x-slot:actions>
        <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-light">
            Visit Project <i data-lucide="external-link" class="h-4 w-4"></i>
        </a>
    </x-slot:actions>
    @endif
</x-site.page-header>

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-3">

        <div class="space-y-10 lg:col-span-2">
            @if($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                class="w-full rounded-2xl border border-slate-200/70 object-cover">
            @endif

            @if($project->description)
            <div>
                <h2 class="text-2xl font-bold">About the project</h2>
                <div class="prose-content mt-4">{!! $md($project->description) !!}</div>
            </div>
            @endif

            @if($project->case_study)
            <div>
                <h2 class="text-2xl font-bold">Case study</h2>
                <div class="prose-content mt-4">{!! $md($project->case_study) !!}</div>
            </div>
            @endif

            @if($project->results)
            <div>
                <h2 class="text-2xl font-bold">Results and outcomes</h2>
                <div class="prose-content mt-4">{!! $md($project->results) !!}</div>
            </div>
            @endif

            @if($project->media->isNotEmpty())
            <div>
                <h2 class="text-2xl font-bold">Gallery</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach($project->media as $image)
                    <img src="{{ asset('storage/' . $image->path) }}"
                        alt="{{ $image->alt_text ?: $project->title }}"
                        @if($image->width && $image->height) width="{{ $image->width }}" height="{{ $image->height }}" @endif
                    loading="lazy" class="w-full rounded-2xl border border-slate-200/70 object-cover">
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="card !p-6">
                <h2 class="text-lg font-bold">Project details</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    @if($project->category)
                    <div>
                        <dt class="font-semibold text-muted">Category</dt>
                        <dd class="mt-1 text-ink">{{ $project->category->name }}</dd>
                    </div>
                    @endif
                    @if($project->industry)
                    <div>
                        <dt class="font-semibold text-muted">Industry</dt>
                        <dd class="mt-1 text-ink">{{ $project->industry->name }}</dd>
                    </div>
                    @endif
                    @if($project->show_client_name && $project->client)
                    <div>
                        <dt class="font-semibold text-muted">Client</dt>
                        <dd class="mt-1 text-ink">{{ $project->client->name }}</dd>
                    </div>
                    @endif
                    @if($project->brand)
                    <div>
                        <dt class="font-semibold text-muted">Brand</dt>
                        <dd class="mt-1 text-ink">{{ $project->brand->name }}</dd>
                    </div>
                    @endif
                    @if(! empty($project->technologies))
                    <div>
                        <dt class="font-semibold text-muted">Technologies</dt>
                        <dd class="mt-2 flex flex-wrap gap-2">
                            @foreach($project->technologies as $tech)
                            <span class="rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent">{{ $tech }}</span>
                            @endforeach
                        </dd>
                    </div>
                    @endif
                </dl>
                <a href="/get-a-quote" class="btn btn-primary mt-6 w-full">Start a Similar Project</a>
            </div>
        </aside>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="More work" title="Related projects" :center="false" />
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($related as $item)
            <a href="{{ route('portfolio.show', $item->slug) }}" class="card group">
                <h3 class="text-lg font-bold">{{ $item->title }}</h3>
                @if($item->short_description)
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item->short_description }}</p>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<x-site.cta-band />
@endsection