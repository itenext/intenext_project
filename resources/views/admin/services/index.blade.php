@extends('layouts.admin')

@section('title', 'Services')
@section('heading', 'Services')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">
        A service page is kept out of Google until it has a <strong>description</strong> or <strong>features</strong>.
    </p>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.services.categories.index') }}" class="btn btn-outline !py-2.5">Manage Categories</a>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary !py-2.5">
            <i data-lucide="plus" class="h-4 w-4"></i> Add Service
        </a>
    </div>
</div>

<form method="GET" action="{{ route('admin.services.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Service name" class="field-input">
    </div>

    <div>
        <label for="category" class="field-label">Category</label>
        <select id="category" name="category" class="field-input">
            <option value="">All categories</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected($cat===(string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status" class="field-label">Show</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="active" @selected($status==='active' )>Active</option>
            <option value="hidden" @selected($status==='hidden' )>Hidden</option>
            <option value="empty" @selected($status==='empty' )>Without content</option>
        </select>
    </div>

    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.services.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($services->total()) }} of {{ number_format($total) }} services
    </div>

    @if($services->isEmpty())
    <p class="p-6 text-sm text-muted">No services match these filters.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[56rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Service</th>
                    <th class="px-6 py-3 font-semibold">Category</th>
                    <th class="px-6 py-3 font-semibold">Content</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($services as $service)
                @php
                $live = $service->is_active && $service->category?->is_active;
                $hasContent = filled($service->description) || ! empty($service->features);
                @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.services.edit', $service) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $service->name }}</a>
                        <p class="text-xs text-muted">/services/{{ $service->category?->slug }}/{{ $service->slug }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $service->category?->name }}</td>
                    <td class="px-6 py-3">
                        @if($hasContent)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Has content</span>
                        @else
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Needs content</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        @if($live)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @elseif(! $service->is_active)
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Category hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $service->sort_order }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($live)
                        <a href="{{ route('services.show', [$service->category->slug, $service->slug]) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $services->links() }}</div>
    @endif
</div>
@endsection