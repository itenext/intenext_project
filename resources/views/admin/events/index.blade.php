@extends('layouts.admin')

@section('title', 'Events')
@section('heading', 'Events')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">An event appears on the website when it is <strong>Active</strong>.</p>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Event
    </a>
</div>

<form method="GET" action="{{ route('admin.events.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Event title" class="field-input">
    </div>
    <div>
        <label for="status" class="field-label">Show</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="upcoming" @selected($status==='upcoming' )>Upcoming and ongoing</option>
            <option value="past" @selected($status==='past' )>Past</option>
            <option value="hidden" @selected($status==='hidden' )>Hidden</option>
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.events.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($events->total()) }} of {{ number_format($total) }} {{ $total === 1 ? 'event' : 'events' }}
    </div>

    @if($events->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $total === 0 ? 'No events yet. Add your first event.' : 'No events match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Event</th>
                    <th class="px-6 py-3 font-semibold">Date</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($events as $event)
                @php
                $end = $event->end_date ?? $event->start_date;
                if (! $event->is_active) { $state = 'Hidden'; $style = 'bg-slate-200 text-slate-700'; }
                elseif (! $event->start_date) { $state = 'Date to be announced'; $style = 'bg-amber-100 text-amber-700'; }
                elseif ($end->isPast()) { $state = 'Past'; $style = 'bg-slate-200 text-slate-700'; }
                elseif ($event->start_date->isFuture()) { $state = 'Upcoming'; $style = 'bg-blue-100 text-blue-700'; }
                else { $state = 'Ongoing'; $style = 'bg-emerald-100 text-emerald-700'; }
                @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($event->image)
                            <img src="{{ asset('storage/' . $event->image) }}" alt="" class="h-10 w-14 rounded-lg border border-slate-200/70 bg-white object-cover">
                            @else
                            <span class="inline-block h-10 w-14 rounded-lg bg-hero"></span>
                            @endif
                            <div>
                                <a href="{{ route('admin.events.edit', $event) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $event->title }}</a>
                                <p class="text-xs text-muted">{{ $event->brand?->name ?? 'No brand linked' }}@if($event->is_featured) &middot; <span class="font-semibold text-amber-600">Featured</span>@endif</p>
                            </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-ink/80">{{ $event->start_date ? $event->start_date->format('d M Y, h:i A') : '—' }}</td>
                    <td class="px-6 py-3"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $style }}">{{ $state }}</span></td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($event->is_active)
                        <a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.events.edit', $event) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $events->links() }}</div>
    @endif
</div>
@endsection