@extends('layouts.student')

@section('title', $course->title . ' | Learning | Intenext Solutions')

@php
$md = fn ($t) => \Illuminate\Support\Str::markdown($t, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
$icons = ['video' => 'video', 'text' => 'book-open', 'file' => 'file-text'];
@endphp

@section('content')
<x-site.page-header :title="$course->title" subtitle="Study the material, then take the assessment to earn your certificate."
    :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], [$course->title, null]]" />

<section class="section">
    <div class="container-x grid gap-8 lg:grid-cols-4">

        <aside class="space-y-6 lg:col-span-1">
            <div class="card !p-5">
                <h2 class="text-base font-bold">Learning material</h2>
                @if($materials->isEmpty())
                <p class="mt-3 text-sm text-muted">Material will be added soon.</p>
                @else
                <ol class="mt-3 space-y-1">
                    @foreach($materials as $item)
                    @php $active = $current && $current->id === $item->id; @endphp
                    <li>
                        <a href="{{ route('student.learn.material', [$enrollment, $item]) }}"
                            @if($active) aria-current="page" @endif
                            class="flex items-start gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-accent-soft text-brand' : 'text-ink/80 hover:bg-surface' }}">
                            <i data-lucide="{{ $icons[$item->type] ?? 'book-open' }}" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>
                            <span>{{ $item->title }}</span>
                        </a>
                    </li>
                    @endforeach
                </ol>
                @endif
            </div>

            <div class="card !p-5">
                <h2 class="flex items-center gap-2 text-base font-bold"><i data-lucide="clipboard-list" class="h-4 w-4 text-accent"></i> Assessment</h2>

                @if($enrollment->passed_at)
                <p class="mt-3 text-sm font-semibold text-emerald-700">Passed with {{ $enrollment->best_score }}%.</p>
                <p class="mt-1 text-sm text-muted">Your certificate will be available soon.</p>
                @elseif(! $quizReady)
                <p class="mt-3 text-sm text-muted">The assessment is not ready yet.</p>
                @else
                <p class="mt-3 text-sm text-muted">
                    Pass mark: {{ $course->pass_percentage }}%.
                    @if($attemptsLeft !== null) {{ $attemptsLeft }} {{ $attemptsLeft === 1 ? 'attempt' : 'attempts' }} left. @endif
                </p>
                <a href="{{ route('student.quiz', $enrollment) }}" class="btn btn-primary mt-4 w-full">
                    {{ $hasOpenAttempt ? 'Resume assessment' : 'Go to assessment' }}
                </a>
                @endif
            </div>

            <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
                <i data-lucide="arrow-right" class="h-4 w-4 rotate-180"></i> My Courses
            </a>
        </aside>

        <div class="lg:col-span-3">
            @if(! $current)
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-muted">
                The learning material for this program will be added soon.
            </div>
            @else
            <article class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-2xl font-bold">{{ $current->title }}</h2>

                @if($current->type === 'video')
                @if($embed)
                <div class="mt-6 aspect-video overflow-hidden rounded-2xl bg-black">
                    <iframe src="{{ $embed }}" title="{{ $current->title }}" class="h-full w-full" loading="lazy"
                        allow="fullscreen; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
                @else
                <p class="mt-4 text-sm text-muted">This video is not available right now. Please contact us.</p>
                @endif
                @endif

                @if($current->type === 'file')
                <a href="{{ route('student.learn.download', [$enrollment, $current]) }}" class="btn btn-primary mt-6">
                    <i data-lucide="download" class="h-4 w-4"></i> Download PDF
                </a>
                @endif

                @if($current->body)
                <div class="prose-content mt-6">{!! $md($current->body) !!}</div>
                @endif
            </article>
            @endif
        </div>
    </div>
</section>
@endsection