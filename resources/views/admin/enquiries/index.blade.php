@extends('layouts.admin')

@section('title', 'Enquiries')
@section('heading', 'Enquiries')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.enquiries.index') }}"
            class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $f['status'] === '' ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
            All ({{ number_format($allCount) }})
        </a>
        @foreach(\App\Models\Enquiry::STATUSES as $key => $label)
        <a href="{{ route('admin.enquiries.index', ['status' => $key]) }}"
            class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $f['status'] === $key ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
            {{ $label }} ({{ number_format($counts[$key] ?? 0) }})
        </a>
        @endforeach
    </div>

    <a href="{{ route('admin.enquiries.export', request()->query()) }}" class="btn btn-outline !py-2">
        <i data-lucide="download" class="h-4 w-4"></i> Export CSV
    </a>
</div>

<form method="GET" action="{{ route('admin.enquiries.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
    <input type="hidden" name="status" value="{{ $f['status'] }}">

    <div class="sm:col-span-2">
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $f['q'] }}" placeholder="Name, email, phone or company" class="field-input">
    </div>

    <div>
        <label for="service" class="field-label">Service</label>
        <select id="service" name="service" class="field-input">
            <option value="">All services</option>
            @foreach($services as $service)
            <option value="{{ $service->id }}" @selected($f['service']===(string) $service->id)>{{ $service->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="district" class="field-label">District</label>
        <select id="district" name="district" class="field-input">
            <option value="">All districts</option>
            @foreach($districts as $district)
            <option value="{{ $district }}" @selected($f['district']===$district)>{{ $district }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="assigned" class="field-label">Assigned to</label>
        <select id="assigned" name="assigned" class="field-input">
            <option value="">Anyone</option>
            <option value="none" @selected($f['assigned']==='none' )>Unassigned</option>
            @foreach($assignees as $user)
            <option value="{{ $user->id }}" @selected($f['assigned']===(string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="source" class="field-label">Source</label>
        <select id="source" name="source" class="field-input">
            <option value="">All forms</option>
            @foreach($sources as $key => $label)
            <option value="{{ $key }}" @selected($f['source']===$key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="from" class="field-label">From</label>
        <input id="from" name="from" type="date" value="{{ $f['from'] }}" class="field-input">
        @error('from')<p class="field-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="to" class="field-label">To</label>
        <input id="to" name="to" type="date" value="{{ $f['to'] }}" class="field-input">
        @error('to')<p class="field-error">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-end gap-3 sm:col-span-2 lg:col-span-4">
        <button type="submit" class="btn btn-primary !py-2.5">Apply filters</button>
        <a href="{{ route('admin.enquiries.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($enquiries->total()) }} {{ $enquiries->total() === 1 ? 'enquiry' : 'enquiries' }} found
    </div>

    @if($enquiries->isEmpty())
    <p class="p-6 text-sm text-muted">No enquiries match these filters.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[56rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Contact</th>
                    <th class="px-6 py-3 font-semibold">Service</th>
                    <th class="px-6 py-3 font-semibold">District</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Assigned</th>
                    <th class="px-6 py-3 font-semibold">Received</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($enquiries as $enquiry)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $enquiry->name }}</a>
                        <p class="text-xs text-muted">{{ $enquiry->email }} &middot; {{ $enquiry->phone }}</p>
                        @if($enquiry->company)<p class="text-xs text-muted">{{ $enquiry->company }}</p>@endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $enquiry->service?->name ?? '—' }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $enquiry->district ?: '—' }}</td>
                    <td class="px-6 py-3"><x-admin.status-badge :status="$enquiry->status" /></td>
                    <td class="px-6 py-3 text-ink/80">{{ $enquiry->assignee?->name ?? 'Unassigned' }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $enquiry->created_at->format('d M Y, h:i A') }}</td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="text-sm font-semibold text-accent hover:underline">Open</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $enquiries->links() }}</div>
    @endif
</div>
@endsection