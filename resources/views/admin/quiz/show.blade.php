@extends('layouts.admin')

@section('title', 'Quiz: ' . $course->title)
@section('heading', 'Quiz & Assessment')

@section('content')
<a href="{{ route('admin.quiz.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> All programs
</a>

<div class="mt-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-xl font-bold">{{ $course->title }}</h2>
    <a href="{{ route('admin.materials.show', $course) }}" class="btn btn-outline !py-2">Manage materials</a>
</div>

<p class="mt-3 rounded-xl border p-3 text-sm font-medium {{ $ready >= 1 ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    {{ $ready >= 1 ? $ready . ' usable ' . ($ready === 1 ? 'question' : 'questions') . '. The assessment is ready.' : 'No usable questions yet, so students cannot take the assessment.' }}
    @if($course->quiz_question_count && $ready < $course->quiz_question_count)
        <br>Each attempt is set to {{ $course->quiz_question_count }} questions, but only {{ $ready }} exist, so all of them will be asked.
        @endif
        @if($ready >= 1 && $ready < 5)
            <br>Tip: add more questions so that retakes are not the same.
            @endif
</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.quiz.settings', $course) }}" class="mt-3 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
    @csrf
    @method('PUT')
    <h3 class="text-base font-bold">Assessment settings</h3>

    <div class="mt-4 grid gap-4 sm:grid-cols-4">
        <div>
            <label for="pass_percentage" class="field-label">Pass mark (%) *</label>
            <input id="pass_percentage" name="pass_percentage" type="number" min="30" max="100" required value="{{ old('pass_percentage', $course->pass_percentage) }}" class="field-input">
        </div>
        <div>
            <label for="quiz_time_limit_minutes" class="field-label">Time limit (minutes)</label>
            <input id="quiz_time_limit_minutes" name="quiz_time_limit_minutes" type="number" min="5" max="300" value="{{ old('quiz_time_limit_minutes', $course->quiz_time_limit_minutes) }}" class="field-input">
            <p class="mt-1.5 text-xs text-muted">Empty means no limit.</p>
        </div>
        <div>
            <label for="quiz_max_attempts" class="field-label">Attempts allowed</label>
            <input id="quiz_max_attempts" name="quiz_max_attempts" type="number" min="1" max="20" value="{{ old('quiz_max_attempts', $course->quiz_max_attempts) }}" class="field-input">
            <p class="mt-1.5 text-xs text-muted">Empty means unlimited.</p>
        </div>
        <div>
            <label for="quiz_question_count" class="field-label">Questions per attempt</label>
            <input id="quiz_question_count" name="quiz_question_count" type="number" min="1" max="200" value="{{ old('quiz_question_count', $course->quiz_question_count) }}" class="field-input">
            <p class="mt-1.5 text-xs text-muted">Empty asks every active question.</p>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-5 !py-2.5">Save settings</button>
</form>

<h3 id="questions" class="mt-10 text-lg font-bold">Questions</h3>

<form method="POST" action="{{ route('admin.quiz.questions.store', $course) }}" class="mt-3 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
    @csrf
    <h4 class="mb-4 text-base font-bold">Add a question</h4>
    @include('admin.quiz._question_fields', ['question' => new \App\Models\QuizQuestion(), 'idp' => 'new', 'nextOrder' => $nextOrder])
    <button type="submit" class="btn btn-primary mt-5 !py-2.5">Add question</button>
</form>

<div class="mt-5 space-y-3">
    @forelse($questions as $question)
    <details class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3">
            <span class="font-semibold text-brand-deep">{{ $question->sort_order }}. {{ \Illuminate\Support\Str::limit($question->question, 90) }}</span>
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $question->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $question->is_active ? 'Active' : 'Hidden' }}</span>
        </summary>

        <form method="POST" action="{{ route('admin.quiz.questions.update', [$course, $question]) }}" class="mt-5">
            @csrf
            @method('PUT')
            @include('admin.quiz._question_fields', ['question' => $question, 'idp' => 'q' . $question->id, 'nextOrder' => $nextOrder])
            <button type="submit" class="btn btn-outline mt-5 !py-2">Save question</button>
        </form>

        <form method="POST" action="{{ route('admin.quiz.questions.destroy', [$course, $question]) }}" class="mt-4 border-t border-slate-200 pt-4"
            onsubmit="return confirm('Delete this question? Attempts already taken are not affected.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-full border border-red-200 px-4 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete question</button>
        </form>
    </details>
    @empty
    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">No questions yet. Add the first one above.</p>
    @endforelse
</div>
@endsection