@extends('layouts.student')

@section('title', 'Assessment | ' . $course->title . ' | Intenext Solutions')

@section('content')
<x-site.page-header :title="'Assessment: ' . $course->title" :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], ['Assessment', null]]">
    @if($remaining !== null)
    <x-slot:actions>
        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-5 py-2.5 text-sm font-semibold text-white">
            <i data-lucide="clock" class="h-4 w-4"></i> Time left: <span id="timer" data-remaining="{{ $remaining }}">--:--</span>
        </span>
    </x-slot:actions>
    @endif
</x-site.page-header>

<section class="section">
    <div class="container-x">
        <form id="quiz-form" method="POST" action="{{ route('student.quiz.submit', [$enrollment, $attempt]) }}" class="mx-auto max-w-3xl space-y-6">
            @csrf

            @foreach($questions as $i => $q)
            <fieldset class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
                <legend class="px-1 text-base font-bold text-brand-deep">{{ $i + 1 }}. {{ $q['question'] }}</legend>
                <div class="mt-4 space-y-2">
                    @foreach($q['options'] as $k => $option)
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3 text-sm transition hover:border-brand has-[:checked]:border-brand has-[:checked]:bg-accent-soft">
                        <input type="radio" name="answers[{{ $q['id'] }}]" value="{{ $k }}" class="mt-0.5 h-4 w-4 border-slate-300 text-brand focus:ring-accent">
                        <span>{{ $option }}</span>
                    </label>
                    @endforeach
                </div>
            </fieldset>
            @endforeach

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit" class="btn btn-primary" onclick="return confirm('Submit your answers? You cannot change them after this.');">Submit answers</button>
                <p class="text-sm text-muted">Unanswered questions count as wrong.</p>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
@if($remaining !== null)
<script>
    (function() {
        var el = document.getElementById('timer');
        var form = document.getElementById('quiz-form');
        if (!el || !form) return;

        var left = parseInt(el.dataset.remaining, 10);
        var submitted = false;

        function show() {
            var m = Math.floor(left / 60),
                s = left % 60;
            el.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }

        form.addEventListener('submit', function() {
            submitted = true;
        });
        show();

        var timer = setInterval(function() {
            left -= 1;
            show();
            if (left <= 0) {
                clearInterval(timer);
                if (!submitted) {
                    submitted = true;
                    form.submit();
                }
            }
        }, 1000);
    })();
</script>
@endif
@endpush