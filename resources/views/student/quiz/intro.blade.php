@extends('layouts.student')

@section('title', 'Assessment | ' . $course->title . ' | Intenext Solutions')

@section('content')
<x-site.page-header :title="'Assessment: ' . $course->title" subtitle="Pass the assessment to become eligible for your certificate."
    :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], [$course->title, route('student.learn', $enrollment)], ['Assessment', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-3xl space-y-6">

            @if(session('error'))
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('error') }}</div>
            @endif

            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-xl font-bold">Before you begin</h2>

                <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-semibold text-muted">Questions</dt>
                        <dd class="mt-1 text-ink">{{ $perAttempt }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-muted">Pass mark</dt>
                        <dd class="mt-1 text-ink">{{ $course->pass_percentage }}%</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-muted">Time limit</dt>
                        <dd class="mt-1 text-ink">{{ $course->quiz_time_limit_minutes ? $course->quiz_time_limit_minutes . ' minutes' : 'None' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-muted">Attempts left</dt>
                        <dd class="mt-1 text-ink">{{ $attemptsLeft === null ? 'Unlimited' : $attemptsLeft }}</dd>
                    </div>
                </dl>

                <ul class="mt-5 list-disc space-y-1 pl-5 text-sm text-muted">
                    <li>Each question has one correct answer.</li>
                    <li>Once you submit, your answers cannot be changed.</li>
                    @if($course->quiz_time_limit_minutes)<li>The timer keeps running even if you close the page.</li>@endif
                    <li>Correct answers are shown after you pass.</li>
                </ul>

                @if($enrollment->passed_at)
                <p class="mt-6 rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">You have already passed this assessment with {{ $enrollment->best_score }}%.</p>
                @elseif($perAttempt < 1)
                    <p class="mt-6 rounded-xl bg-surface p-4 text-sm font-semibold text-muted">The assessment is not ready yet. Please check back soon.</p>
                    @elseif($open)
                    <a href="{{ route('student.quiz.attempt', [$enrollment, $open]) }}" class="btn btn-primary mt-6">Resume your attempt</a>
                    @elseif($attemptsLeft !== null && $attemptsLeft < 1)
                        <p class="mt-6 rounded-xl bg-surface p-4 text-sm font-semibold text-muted">You have used all your attempts. Please contact us for help.</p>
                        @else
                        <form method="POST" action="{{ route('student.quiz.start', $enrollment) }}" class="mt-6">
                            @csrf
                            <button type="submit" class="btn btn-primary">Start the assessment</button>
                        </form>
                        @endif
            </div>

            @if($past->isNotEmpty())
            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold">Your attempts</h2>
                <ul class="mt-4 divide-y divide-slate-100 text-sm">
                    @foreach($past as $item)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                        <span class="text-muted">{{ $item->submitted_at->format('d M Y, h:i A') }}</span>
                        <span class="font-semibold {{ $item->passed ? 'text-emerald-700' : 'text-ink' }}">{{ $item->score_percent }}% · {{ $item->passed ? 'Passed' : 'Not passed' }}</span>
                        <a href="{{ route('student.quiz.result', [$enrollment, $item]) }}" class="font-semibold text-accent hover:underline">View</a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection