@extends('layouts.admin')

@section('title', 'Clients')
@section('heading', 'Clients')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">List only clients who have agreed to be named on the website.</p>
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Client
    </a>
</div>

<form method="GET" action="{{ route('admin.clients.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Client name" class="field-input">
    </div>
    <div>
        <label for="status" class="field-label">Status</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="active" @selected($status==='active' )>Active</option>
            <option value="hidden" @selected($status==='hidden' )>Hidden</option>
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.clients.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($clients->total()) }} of {{ number_format($total) }} {{ $total === 1 ? 'client' : 'clients' }}
    </div>

    @if($clients->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $total === 0 ? 'No clients yet. Add your first one.' : 'No clients match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[44rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Client</th>
                    <th class="px-6 py-3 font-semibold">Industry</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($clients as $client)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($client->logo)
                            <img src="{{ asset('storage/' . $client->logo) }}" alt="" class="h-10 w-10 rounded-lg border border-slate-200/70 bg-white object-contain">
                            @else
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-brand text-sm font-bold text-white">{{ mb_substr($client->name, 0, 1) }}</span>
                            @endif
                            <div>
                                <a href="{{ route('admin.clients.edit', $client) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $client->name }}</a>
                                @if($client->is_featured)<p class="text-xs font-semibold text-amber-600">Featured</p>@endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $client->industry?->name ?? '—' }}</td>
                    <td class="px-6 py-3">
                        @if($client->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $client->sort_order }}</td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('admin.clients.edit', $client) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $clients->links() }}</div>
    @endif
</div>
@endsection