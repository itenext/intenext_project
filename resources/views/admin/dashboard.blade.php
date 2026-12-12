@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@php
$statusStyles = [
'new' => 'bg-blue-100 text-blue-700',
'contacted' => 'bg-amber-100 text-amber-700',
'follow_up' => 'bg-purple-100 text-purple-700',
'proposal_sent' => 'bg-indigo-100 text-indigo-700',
'converted' => 'bg-emerald-100 text-emerald-700',
'closed' => 'bg-slate-200 text-slate-700',
];
@endphp

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-extrabold">Welcome, {{ auth()->user()->name }}</h2>
    <p class="mt-1 text-sm text-muted">Here is what is happening on the Intenext website.</p>
</div>

@if(count($cards))
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach($cards as $card)
    <div class="flex items-center gap-4 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
            <i data-lucide="{{ $card['icon'] }}" class="h-6 w-6"></i>
        </span>
        <div>
            <p class="font-display text-3xl font-extrabold text-brand-deep">{{ number_format($card['value']) }}</p>
            <p class="text-sm font-medium text-muted">{{ $card['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>
@endif

@if($chart)
<div class="mt-8 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-lg font-bold">Monthly enquiries</h2>
        <p class="text-sm text-muted">Last 12 months &middot; {{ number_format($chart['total']) }} total</p>
    </div>
    <div class="relative mt-5 h-72">
        <canvas id="enquiry-chart"
            data-labels="{{ json_encode($chart['labels']) }}"
            data-values="{{ json_encode($chart['values']) }}"
            role="img" aria-label="Bar chart of enquiries per month for the last 12 months"></canvas>
    </div>
</div>

<div class="mt-8 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="flex items-center justify-between gap-2 border-b border-slate-200/70 p-5 sm:px-6">
        <h2 class="text-lg font-bold">Recent enquiries</h2>
        @if($u = \App\Support\AdminAccess::url('enquiries'))
        <a href="{{ $u }}" class="text-sm font-semibold text-accent hover:underline">View all</a>
        @endif
    </div>

    @if($recent->isEmpty())
    <p class="p-6 text-sm text-muted">No enquiries yet. They will appear here as soon as someone submits the contact or quote form.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[40rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Name</th>
                    <th class="px-6 py-3 font-semibold">Service</th>
                    <th class="px-6 py-3 font-semibold">District</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Received</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($recent as $enquiry)
                <tr>
                    <td class="px-6 py-3">
                        <p class="font-semibold text-brand-deep">{{ $enquiry->name }}</p>
                        <p class="text-xs text-muted">{{ $enquiry->email }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $enquiry->service?->name ?? '—' }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $enquiry->district ?: '—' }}</td>
                    <td class="px-6 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyles[$enquiry->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $enquiry->status_label }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $enquiry->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endif

@if(count($courseCards))
<div class="mt-8">
    <h2 class="text-lg font-bold">Courses &amp; Programs</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($courseCards as $card)
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent">
                <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5"></i>
            </span>
            <div>
                <p class="font-display text-2xl font-extrabold text-brand-deep">{{ number_format($card['value']) }}</p>
                <p class="text-xs font-medium text-muted">{{ $card['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@if($recentTraining->isNotEmpty() || $recentWorkshops->isNotEmpty())
<div class="mt-8 grid gap-6 lg:grid-cols-2">
    @if($recentTraining->isNotEmpty())
    <div class="rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200/70 p-5">
            <h2 class="text-lg font-bold">Recent training applications</h2>
            @if($u = \App\Support\AdminAccess::url('training_enquiries'))
            <a href="{{ $u }}" class="text-sm font-semibold text-accent hover:underline">View all</a>
            @endif
        </div>
        <ul class="divide-y divide-slate-100">
            @foreach($recentTraining as $a)
            <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                <div>
                    <p class="font-semibold text-brand-deep">{{ $a->name }}</p>
                    <p class="text-xs text-muted">{{ $a->course?->title }} &middot; {{ $a->created_at->format('d M Y') }}</p>
                </div>
                <a href="{{ route('admin.training_enquiries.show', $a) }}" class="font-semibold text-accent">Open</a>
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    @if($recentWorkshops->isNotEmpty())
    <div class="rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200/70 p-5">
            <h2 class="text-lg font-bold">Recent workshop enquiries</h2>
            @if($u = \App\Support\AdminAccess::url('workshop_enquiries'))
            <a href="{{ $u }}" class="text-sm font-semibold text-accent hover:underline">View all</a>
            @endif
        </div>
        <ul class="divide-y divide-slate-100">
            @foreach($recentWorkshops as $w)
            <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                <div>
                    <p class="font-semibold text-brand-deep">{{ $w->college_name }}</p>
                    <p class="text-xs text-muted">{{ $w->topic_name }} &middot; {{ $w->created_at->format('d M Y') }}</p>
                </div>
                <a href="{{ route('admin.workshop_enquiries.show', $w) }}" class="font-semibold text-accent">Open</a>
            </li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
@endif
<div class="mt-8">
    <h2 class="text-lg font-bold">Quick actions</h2>
    <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <a href="{{ url('/') }}" target="_blank" rel="noopener"
            class="flex items-center gap-3 rounded-xl border border-slate-200/70 bg-white p-4 text-sm font-semibold text-brand shadow-sm transition hover:border-brand">
            <i data-lucide="globe" class="h-5 w-5 text-accent"></i> View Website
        </a>

        @foreach($actions as $action)
        @if($action['url'])
        <a href="{{ $action['url'] }}"
            class="flex items-center gap-3 rounded-xl border border-slate-200/70 bg-white p-4 text-sm font-semibold text-brand shadow-sm transition hover:border-brand">
            <i data-lucide="{{ $action['icon'] }}" class="h-5 w-5 text-accent"></i> {{ $action['label'] }}
        </a>
        @else
        <span aria-disabled="true"
            class="flex cursor-not-allowed items-center gap-3 rounded-xl border border-dashed border-slate-300 bg-white/60 p-4 text-sm font-semibold text-muted">
            <i data-lucide="{{ $action['icon'] }}" class="h-5 w-5"></i>
            <span class="flex-1">{{ $action['label'] }}</span>
            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide">Soon</span>
        </span>
        @endif
        @endforeach
    </div>
</div>
@endsection