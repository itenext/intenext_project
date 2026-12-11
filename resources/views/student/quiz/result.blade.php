@extends('layouts.student')

@section('title', 'Result | ' . $course->title . ' | Intenext Solutions')

@section('content')
<x-site.page-header :title="$attempt->passed ? 'You passed!' : 'Assessment result'" :subtitle="$course->title"
    :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], ['Result', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-3xl space-y-6">

            <div class="rounded-2xl border border-slate-200/70 bg-white p-8 text-center shadow-sm">
                <p class="font-display text-5xl font-extrabold {{ $attempt->passed ? 'text-emerald-600' : 'text-brand-deep' }}">{{ $attempt->score_percent }}%</p>
                <p class="mt-2 text-sm text-muted">{{ $attempt->correct_count }} of {{ $attempt->total }} correct · pass mark {{ $course->pass_percentage }}%</p>

                @if($attempt->passed)
                <p class="mt-4 text-base font-semibold text-emerald-700">Congratulations! You have passed this assessment.</p>
                <p class="mt-1 text-sm text-muted">Your certificate will be available on your dashboard soon.</p>
                @else
                <p class="mt-4 text-base font-semibold text-brand-deep">You did not reach the pass mark this time.</p>
                <p class="mt-1 text-sm text-muted">
                    @if($attemptsLeft === null) You can try again.
                    @elseif($attemptsLeft > 0) You have {{ $attemptsLeft }} {{ $attemptsLeft === 1 ? 'attempt' : 'attempts' }} left. Revise the material and try again.
                    @else You have used all your attempts. Please contact us for help. @endif
                </p>
                @endif

                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('student.learn', $enrollment) }}" class="btn btn-outline">Back to material</a>
                    @unless($attempt->passed)
                    @if($attemptsLeft === null || $attemptsLeft > 0)
                    <a href="{{ route('student.quiz', $enrollment) }}" class="btn btn-primary">Try again</a>
                    @endif
                    @endunless
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline">My Courses</a>
                </div>
            </div>

            {{-- Correct answers are revealed only after the student has passed. --}}
            @if($attempt->passed)
            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold">Review</h2>
                <ol class="mt-5 space-y-6">
                    @foreach($attempt->questions as $i => $q)
                    @php
                    $chosen = $attempt->answers[$q['id']] ?? null;
                    $right = (int) $q['correct_index'];
                    @endphp
                    <li>
                        <p class="font-semibold text-brand-deep">{{ $i + 1 }}. {{ $q['question'] }}</p>
                        <ul class="mt-2 space-y-1 text-sm">
                            @foreach($q['options'] as $k => $option)
                            <li class="rounded-lg px-3 py-2 {{ $k === $right ? 'bg-emerald-50 font-semibold text-emerald-800' : ($k === $chosen ? 'bg-red-50 text-red-700' : 'text-ink/80') }}">
                                {{ $option }}
                                @if($k === $right) <span class="text-xs">(correct)</span>@endif
                                @if($k === $chosen && $k !== $right) <span class="text-xs">(your answer)</span>@endif
                            </li>
                            @endforeach
                        </ul>
                        @if(! empty($q['explanation']))
                        <p class="mt-2 text-sm text-muted">{{ $q['explanation'] }}</p>
                        @endif
                    </li>
                    @endforeach
                </ol>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection