@extends('layouts.app')

@section('title', 'Client Testimonials | Intenext Solutions')
@section('meta_description', 'Read what clients say about working with Intenext Solutions for software development and digital marketing.')

@push('head')
@if($testimonials->isEmpty())
<meta name="robots" content="noindex,follow">
@endif
@endpush

@section('content')
<x-site.page-header title="Client Testimonials"
    subtitle="Feedback from the organisations we have worked with."
    :breadcrumbs="[['Home', '/'], ['Testimonials', null]]" />

<section class="section">
    <div class="container-x">
        @if($testimonials->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">Client testimonials will be published here soon.</p>
        @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($testimonials as $testimonial)
            <figure class="card reveal flex flex-col">
                <i data-lucide="quote" class="h-8 w-8 text-accent"></i>

                @if($testimonial->rating)
                <div class="mt-3 flex gap-1" aria-label="Rated {{ $testimonial->rating }} out of 5">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                        <i data-lucide="star" class="h-4 w-4 fill-current text-amber-500"></i>
                        @endfor
                </div>
                @endif

                <blockquote class="mt-4 flex-1 text-sm leading-relaxed text-ink/80">{{ $testimonial->content }}</blockquote>

                <figcaption class="mt-6 flex items-center gap-3 border-t border-slate-200/70 pt-4">
                    @if($testimonial->photo)
                    <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->author_name }}"
                        width="40" height="40" loading="lazy" class="h-10 w-10 rounded-full object-cover">
                    @endif
                    <div>
                        <p class="font-semibold text-brand-deep">{{ $testimonial->author_name }}</p>
                        @if($testimonial->designation || $testimonial->company)
                        <p class="text-xs text-muted">{{ collect([$testimonial->designation, $testimonial->company])->filter()->implode(', ') }}</p>
                        @endif
                    </div>
                </figcaption>
            </figure>
            @endforeach
        </div>
        @endif
    </div>
</section>

<x-site.cta-band />
@endsection