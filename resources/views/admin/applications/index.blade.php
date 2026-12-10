@extends('layouts.admin')

@section('title', 'Job Applications')
@section('heading', 'Job Applications')

@php
$badge = [
'new' => 'bg-blue-100 text-blue-700',
'reviewed' => 'bg-amber-100 text-amber-700',
'shortlisted' => 'bg-indigo-100 text-indigo-700',
'rejected' => 'bg-slate-200 text-slate-700',
'hired' => 'bg-emerald-100 text-emerald-700',
];
@endphp

@section('content')
<p class="text-sm text-muted">Applicants' personal details are visible only to Super Admins and Admins.</p>

<div class="mt-4 flex flex-wrap gap-2">
    <a href="{{ route('admin.applications.index', array_filter(['career' => $career])) }}"
        class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $status === '' ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
        All ({{ number_format($allCount) }})
    </a>
    @foreach(\App\Models\JobApplication::STATUSES as $key => $label)
    <a href="{{ route('admin.applications.index', array_filter(['status' => $key, 'career' => $career])) }}"
        class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $status === $key ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
        {{ $label }} ({{ number_format($counts[$key] ?? 0) }})
    </a>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.applications.index') }}" class="mt-4 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <input type="hidden" name="status" value="{{ $status }}">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Name, email or phone" class="field-input">
    </div>
    <div>
        <label for="career" class="field-label">Job</label>
        <select id="career" name="career" class="field-input">
            <option value="">All jobs</option>
            <option value="none" @selected($career==='none' )>Job removed</option>
            @foreach($careers as $item)
            <option value="{{ $item->id }}" @selected($career===(string) $item->id)>{{ $item->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.applications.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($applications->total()) }} {{ $applications->total() === 1 ? 'application' : 'applications' }}
    </div>

    @if($applications->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $allCount === 0 ? 'No applications yet.' : 'No applications match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Applicant</th>
                    <th class="px-6 py-3 font-semibold">Job</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Applied</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($applications as $application)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.applications.show', $application) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $application->name }}</a>
                        <p class="text-xs text-muted">{{ $application->email }} &middot; {{ $application->phone }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $application->career?->title ?? 'Job removed' }}</td>
                    <td class="px-6 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$application->status] ?? 'bg-slate-100 text-slate-700' }}">{{ \App\Models\JobApplication::STATUSES[$application->status] ?? $application->status }}</span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $application->created_at->format('d M Y, h:i A') }}</td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('admin.applications.show', $application) }}" class="text-sm font-semibold text-accent hover:underline">Open</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $applications->links() }}</div>
    @endif
</div>
@endsection