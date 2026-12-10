@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('heading', 'Activity Logs')

@php
$tone = function (string $action) {
if (str_contains($action, 'failed') || str_contains($action, 'deleted')) return 'bg-red-100 text-red-700';
if (in_array($action, ['login', 'logout'], true)) return 'bg-slate-200 text-slate-700';
if (str_contains($action, 'created')) return 'bg-emerald-100 text-emerald-700';
return 'bg-blue-100 text-blue-700';
};
@endphp

@section('content')
<p class="text-sm text-muted">A read-only record of what happens in the admin panel. Entries cannot be edited or deleted here.</p>

@if($failedLast24h > 0)
<p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm font-medium text-amber-800">
    {{ number_format($failedLast24h) }} failed login {{ $failedLast24h === 1 ? 'attempt' : 'attempts' }} in the last 24 hours.
    <a href="{{ route('admin.logs.index', ['action' => 'login_failed']) }}" class="underline">View them</a>
</p>
@endif

<form method="GET" action="{{ route('admin.logs.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
    <div class="sm:col-span-2">
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Search the description" class="field-input">
    </div>
    <div>
        <label for="action" class="field-label">Action</label>
        <select id="action" name="action" class="field-input">
            <option value="">All actions</option>
            @foreach($actions as $item)
            <option value="{{ $item }}" @selected($action===$item)>{{ \Illuminate\Support\Str::headline($item) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="user" class="field-label">Who</label>
        <select id="user" name="user" class="field-input">
            <option value="">Anyone</option>
            <option value="visitor" @selected($user==='visitor' )>Not signed in</option>
            @foreach($users as $item)
            <option value="{{ $item->id }}" @selected($user===(string) $item->id)>{{ $item->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="from" class="field-label">From</label>
        <input id="from" name="from" type="date" value="{{ $from }}" class="field-input">
        @error('from')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="to" class="field-label">To</label>
        <input id="to" name="to" type="date" value="{{ $to }}" class="field-input">
        @error('to')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="flex items-end gap-3 sm:col-span-2">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.logs.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($logs->total()) }} of {{ number_format($total) }} {{ $total === 1 ? 'entry' : 'entries' }}
    </div>

    @if($logs->isEmpty())
    <p class="p-6 text-sm text-muted">No entries match these filters.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[56rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">When</th>
                    <th class="px-6 py-3 font-semibold">Who</th>
                    <th class="px-6 py-3 font-semibold">Action</th>
                    <th class="px-6 py-3 font-semibold">What happened</th>
                    <th class="px-6 py-3 font-semibold">IP address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 align-top">
                @foreach($logs as $log)
                <tr class="hover:bg-surface/60">
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $log->created_at->format('d M Y, h:i:s A') }}</td>
                    <td class="px-6 py-3 text-ink/85">{{ $log->user?->name ?? 'Not signed in' }}</td>
                    <td class="px-6 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $tone($log->action) }}">{{ \Illuminate\Support\Str::headline($log->action) }}</span>
                    </td>
                    <td class="px-6 py-3 text-ink/85">
                        {{ $log->description ?: '—' }}
                        @if($log->subject_type || $log->properties)
                        <details class="mt-1">
                            <summary class="cursor-pointer text-xs font-semibold text-accent">Details</summary>
                            <div class="mt-2 rounded-lg bg-surface p-3 text-xs text-ink/80">
                                @if($log->subject_type)
                                <p><strong>Record:</strong> {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</p>
                                @endif
                                @if($log->properties)
                                <pre class="mt-1 overflow-x-auto whitespace-pre-wrap">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                @endif
                            </div>
                        </details>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $log->ip_address ?: '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $logs->links() }}</div>
    @endif
</div>
@endsection