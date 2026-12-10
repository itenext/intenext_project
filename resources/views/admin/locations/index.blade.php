@extends('layouts.admin')

@section('title', 'Locations')
@section('heading', 'Locations')

@php use App\Support\ContentCheck; @endphp

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">
        A location page goes live only with at least <strong>{{ $min }} characters</strong> of original content.
        {{ $publishedCount }} of {{ $total }} published.
    </p>
    <a href="{{ route('admin.locations.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Location
    </a>
</div>

<form method="GET" action="{{ route('admin.locations.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="District or city name" class="field-input">
    </div>
    <div>
        <label for="status" class="field-label">Show</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="published" @selected($status==='published' )>Published</option>
            <option value="draft" @selected($status==='draft' )>Draft (has text, not published)</option>
            <option value="empty" @selected($status==='empty' )>Without content</option>
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.locations.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($locations->total()) }} {{ $locations->total() === 1 ? 'location' : 'locations' }}
    </div>

    @if($locations->isEmpty())
    <p class="p-6 text-sm text-muted">No locations match these filters.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[44rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Location</th>
                    <th class="px-6 py-3 font-semibold">Content</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($locations as $location)
                @php $chars = ContentCheck::length($location->content); @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.locations.edit', $location) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $location->name }}</a>
                        <p class="text-xs text-muted">/locations/{{ $location->slug }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ number_format($chars) }} / {{ $min }}</td>
                    <td class="px-6 py-3">
                        @if($location->is_published)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Published</span>
                        @elseif($chars === 0)
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Empty, hidden</span>
                        @elseif($chars < $min)
                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Hidden, too short</span>
                            @else
                            <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Hidden, ready to publish</span>
                            @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($location->is_published)
                        <a href="{{ route('locations.show', $location->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.locations.edit', $location) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $locations->links() }}</div>
    @endif
</div>
@endsection