@extends('layouts.admin')

@section('title', 'Careers')
@section('heading', 'Careers')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">A job is shown on the website while it is <strong>Active</strong> and before its closing date.</p>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.applications.index') }}" class="btn btn-outline !py-2.5">View Applications</a>
        <a href="{{ route('admin.careers.create') }}" class="btn btn-primary !py-2.5">
            <i data-lucide="plus" class="h-4 w-4"></i> Add Job
        </a>
    </div>
</div>

<form method="GET" action="{{ route('admin.careers.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Job title or department" class="field-input">
    </div>
    <div>
        <label for="status" class="field-label">Show</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="live" @selected($status==='live' )>Live</option>
            <option value="closed" @selected($status==='closed' )>Closed (date passed)</option>
            <option value="hidden" @selected($status==='hidden' )>Hidden</option>
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.careers.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($careers->total()) }} of {{ number_format($total) }} {{ $total === 1 ? 'job' : 'jobs' }}
    </div>

    @if($careers->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $total === 0 ? 'No jobs yet. Add a job when you are hiring.' : 'No jobs match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Job</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Closing date</th>
                    <th class="px-6 py-3 font-semibold">Applications</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($careers as $career)
                @php
                $closed = $career->closing_date && $career->closing_date->lt(today());
                $live = $career->is_active && ! $closed;
                @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.careers.edit', $career) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $career->title }}</a>
                        <p class="text-xs text-muted">{{ collect([$career->department, $career->location, $career->employment_type])->filter()->implode(' · ') ?: '—' }}</p>
                    </td>
                    <td class="px-6 py-3">
                        @if(! $career->is_active)
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @elseif($closed)
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Closed</span>
                        @else
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-ink/80">{{ $career->closing_date ? $career->closing_date->format('d M Y') : 'No closing date' }}</td>
                    <td class="px-6 py-3">
                        @if($career->applications_count > 0)
                        <a href="{{ route('admin.applications.index', ['career' => $career->id]) }}" class="font-semibold text-accent hover:underline">{{ $career->applications_count }}</a>
                        @if($career->new_applications_count > 0)
                        <span class="ml-1 rounded-full bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-700">{{ $career->new_applications_count }} new</span>
                        @endif
                        @else
                        <span class="text-muted">0</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($live)
                        <a href="{{ route('careers.show', $career->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.careers.edit', $career) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $careers->links() }}</div>
    @endif
</div>
@endsection