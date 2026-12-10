@extends('layouts.admin')

@section('title', 'Industries')
@section('heading', 'Industries')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">An industry page is kept out of Google until it has a <strong>description</strong>.</p>
    <a href="{{ route('admin.industries.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Industry
    </a>
</div>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    @if($industries->isEmpty())
    <p class="p-6 text-sm text-muted">No industries yet.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[44rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Industry</th>
                    <th class="px-6 py-3 font-semibold">Content</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($industries as $industry)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.industries.edit', $industry) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $industry->name }}</a>
                        <p class="text-xs text-muted">/industries/{{ $industry->slug }}</p>
                    </td>
                    <td class="px-6 py-3">
                        @if(filled($industry->description))
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Has content</span>
                        @else
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Needs content</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        @if($industry->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $industry->sort_order }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($industry->is_active)
                        <a href="{{ route('industries.show', $industry->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.industries.edit', $industry) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection