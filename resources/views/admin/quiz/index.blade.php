@extends('layouts.admin')

@section('title', 'Quiz & Assessment')
@section('heading', 'Quiz & Assessment')

@section('content')
<p class="text-sm text-muted">Every certification program has its own assessment. A student must pass it to become eligible for the certificate.</p>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Program</th>
                    <th class="px-6 py-3 font-semibold">Active questions</th>
                    <th class="px-6 py-3 font-semibold">Pass mark</th>
                    <th class="px-6 py-3 font-semibold">Time limit</th>
                    <th class="px-6 py-3 font-semibold">Attempts</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($courses as $course)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3 font-semibold text-brand-deep">{{ $course->title }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $course->active_questions_count }} <span class="text-xs text-muted">of {{ $course->questions_count }}</span></td>
                    <td class="px-6 py-3 text-ink/80">{{ $course->pass_percentage }}%</td>
                    <td class="px-6 py-3 text-ink/80">{{ $course->quiz_time_limit_minutes ? $course->quiz_time_limit_minutes . ' min' : 'None' }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $course->quiz_max_attempts ?? 'Unlimited' }}</td>
                    <td class="px-6 py-3">
                        @if($course->active_questions_count >= 1)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Ready</span>
                        @else
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">No questions</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right"><a href="{{ route('admin.quiz.show', $course) }}" class="text-sm font-semibold text-accent hover:underline">Manage</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-muted">No certification programs yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection