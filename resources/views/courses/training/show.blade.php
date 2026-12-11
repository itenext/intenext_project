@extends('layouts.app')

@section('title', $course->meta_title ?: $course->title . ' | Professional Training | Intenext Solutions')
@section('meta_description', $course->meta_description ?: ($course->short_description ?: 'Offline classroom training in ' . $course->title . ' at the Intenext training center.'))
@section('og_image', $course->thumbnail ? asset('storage/' . $course->thumbnail) : '')

@php
$md = fn ($t) => \Illuminate\Support\Str::markdown($t, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
// The Apply Now button switches on by itself once the application route exists (a later step).
$canApply = \Illuminate\Support\Facades\Route::has('courses.training.apply');
$applyUrl = $canApply ? route('courses.training.apply', $course->slug) : '/contact';
$applyLabel = $canApply ? 'Apply Now' : 'Contact Us to Apply';
$centerAddress = \App\Models\WebsiteSetting::get('training_center_address');
@endphp

@push('head')
@unless($course->has_content)
{{-- No real content yet: keep this page out of search results. --}}
<meta name="robots" content="noindex,follow">
@endunless
@endpush

@section('content')
<x-site.page-header :title="$course->title" :subtitle="$course->short_description"
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Professional Training', '/courses/training'], [$course->title, null]]">
    <x-slot:actions>
        <a href="{{ $applyUrl }}" class="btn btn-light">{{ $applyLabel }} <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
    </x-slot:actions>
</x-site.page-header>

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-3">

        <div class="space-y-10 lg:col-span-2">
            @if($course->thumbnail)
            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}"
                class="w-full rounded-2xl border border-slate-200/70 object-cover">
            @endif

            @if($course->overview)
            <div>
                <h2 class="text-2xl font-bold">Course description</h2>
                <div class="prose-content mt-4">{!! $md($course->overview) !!}</div>
            </div>
            @endif

            @if($course->syllabus)
            <div>
                <h2 class="text-2xl font-bold">Complete syllabus</h2>
                <div class="prose-content mt-4">{!! $md($course->syllabus) !!}</div>
            </div>
            @endif

            @if(! empty($course->projects))
            <div>
                <h2 class="text-2xl font-bold">Practical projects</h2>
                <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach($course->projects as $project)
                    <li class="flex items-start gap-3 rounded-xl bg-surface p-4 text-sm font-medium text-ink/85">
                        <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>{{ $project }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            @unless($course->has_content)
            <p class="text-base leading-relaxed text-muted">The full details of this course are being added. Contact us to know about syllabus, batches and fees.</p>
            @endunless
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="card !p-6">
                <p class="eyebrow">Training fees</p>
                <p class="mt-2 font-display text-3xl font-extrabold text-brand-deep">{{ $course->fee_label ?? 'On request' }}</p>
                @if($course->fee_note)<p class="mt-1 text-xs text-muted">{{ $course->fee_note }}</p>@endif

                <dl class="mt-5 space-y-4 text-sm">
                    @if($course->duration)
                    <div>
                        <dt class="font-semibold text-muted">Duration</dt>
                        <dd class="mt-1 text-ink">{{ $course->duration }}</dd>
                    </div>
                    @endif
                    @if($course->eligibility)
                    <div>
                        <dt class="font-semibold text-muted">Eligibility</dt>
                        <dd class="mt-1 whitespace-pre-line text-ink">{{ $course->eligibility }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="font-semibold text-muted">Training center</dt>
                        <dd class="mt-1 whitespace-pre-line text-ink">{{ $centerAddress ?: 'The location is shared when you apply.' }}</dd>
                    </div>
                    @php
                    $openBatches = \App\Models\TrainingBatch::where('course_id', $course->id)
                    ->openForApplication()->orderBy('start_date')->get();
                    @endphp
                    <div>
                        <dt class="font-semibold text-muted">Batches</dt>
                        <dd class="mt-1 space-y-2 text-ink">
                            @forelse($openBatches as $b)
                            <p>
                                <span class="font-semibold">{{ $b->name }}</span>
                                @if($b->start_date)<br><span class="text-muted">Starts {{ $b->start_date->format('d M Y') }}</span>@endif
                                @if($b->timing)<br><span class="text-muted">{{ $b->timing }}</span>@endif
                                @if($b->effective_fee && (float) $b->fee > 0)<br><span class="text-muted">Fee: {{ \App\Support\Money::inr($b->fee) }}</span>@endif
                            </p>
                            @empty
                            Shared by our team when you apply.
                            @endforelse
                        </dd>
                    </div>
                </dl>

                <a href="{{ $applyUrl }}" class="btn btn-primary mt-6 w-full">{{ $applyLabel }}</a>
                <p class="mt-3 text-center text-xs text-muted">No online payment is needed to apply.</p>
            </div>
        </aside>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="More courses" title="Other training courses" :center="false" />
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($related as $item)
            @include('courses._card', ['course' => $item])
            @endforeach
        </div>
    </div>
</section>
@endif

<x-site.cta-band title="Ready to start learning?" text="Apply now or talk to our team about batches and fees."
    :primaryLabel="$applyLabel" :primaryUrl="$applyUrl" secondaryLabel="All Training Courses" secondaryUrl="/courses/training" />
@endsection