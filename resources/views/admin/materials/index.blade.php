@extends('layouts.admin')

@section('title', 'Learning Materials')
@section('heading', 'Learning Materials')

@section('content')
<p class="text-sm text-muted">Choose a certification program to manage its videos, text lessons and PDF files. Only enrolled students can see them.</p>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[40rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Program</th>
                    <th class="px-6 py-3 font-semibold">Materials</th>
                    <th class="px-6 py-3 font-semibold">Quiz questions</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($courses as $course)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3 font-semibold text-brand-deep">{{ $course->title }}</td>
                    <td class="px-6 py-3 {{ $course->materials_count ? 'text-ink' : 'text-amber-700' }}">{{ $course->materials_count }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $course->questions_count }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        <a href="{{ route('admin.materials.show', $course) }}" class="mr-4 text-sm font-semibold text-accent hover:underline">Materials</a>
                        <a href="{{ route('admin.quiz.show', $course) }}" class="text-sm font-semibold text-accent hover:underline">Quiz</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-muted">No certification programs yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection