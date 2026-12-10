@extends('layouts.admin')

@section('title', 'Lead Pipeline')
@section('heading', 'Lead Pipeline')

@section('content')
<p class="text-sm text-muted">Every enquiry sits in one column. Open a card to change its status. Each column shows the latest {{ $perColumn }}.</p>

<div class="mt-5 flex gap-4 overflow-x-auto pb-4">
    @foreach($columns as $status => $column)
    <section class="w-72 shrink-0 rounded-2xl border border-slate-200/70 bg-white shadow-sm" aria-label="{{ $column['label'] }}">
        <header class="flex items-center justify-between gap-2 border-b border-slate-200/70 p-4">
            <x-admin.status-badge :status="$status" />
            <span class="text-sm font-bold text-brand-deep">{{ number_format($column['total']) }}</span>
        </header>

        <div class="max-h-[32rem] space-y-3 overflow-y-auto p-3">
            @forelse($column['items'] as $enquiry)
            <a href="{{ route('admin.enquiries.show', $enquiry) }}"
                class="block rounded-xl border border-slate-200/70 bg-surface p-3 transition hover:border-brand">
                <p class="text-sm font-semibold text-brand-deep">{{ $enquiry->name }}</p>
                @if($enquiry->service)<p class="mt-0.5 text-xs text-ink/80">{{ $enquiry->service->name }}</p>@endif
                <p class="mt-1 text-xs text-muted">
                    {{ $enquiry->created_at->format('d M Y') }}
                    @if($enquiry->assignee) &middot; {{ $enquiry->assignee->name }} @endif
                </p>
                @if($enquiry->follow_up_at)
                <p class="mt-1 text-xs font-semibold {{ $enquiry->follow_up_at->isPast() && ! in_array($status, ['converted', 'closed'], true) ? 'text-red-600' : 'text-accent' }}">
                    Follow-up {{ $enquiry->follow_up_at->format('d M, h:i A') }}
                </p>
                @endif
            </a>
            @empty
            <p class="p-2 text-xs text-muted">Nothing here.</p>
            @endforelse
        </div>

        @if($column['total'] > $perColumn)
        <footer class="border-t border-slate-200/70 p-3 text-center">
            <a href="{{ route('admin.enquiries.index', ['status' => $status]) }}" class="text-xs font-semibold text-accent hover:underline">
                View all {{ number_format($column['total']) }}
            </a>
        </footer>
        @endif
    </section>
    @endforeach
</div>
@endsection