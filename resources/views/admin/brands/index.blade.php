@extends('layouts.admin')

@section('title', 'Trusted Brands')
@section('heading', 'Trusted Brands')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">
        A brand appears on the website only when it is <strong>Active</strong> and has a <strong>Relationship</strong> set.
    </p>
    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Brand
    </a>
</div>

<form method="GET" action="{{ route('admin.brands.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
    <div class="sm:col-span-2">
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Brand name or category" class="field-input">
    </div>

    <div>
        <label for="relationship" class="field-label">Relationship</label>
        <select id="relationship" name="relationship" class="field-input">
            <option value="">All</option>
            <option value="none" @selected($rel==='none' )>Not set</option>
            @foreach($relationships as $value => $label)
            <option value="{{ $value }}" @selected($rel===$value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status" class="field-label">Status</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="active" @selected($status==='active' )>Active</option>
            <option value="hidden" @selected($status==='hidden' )>Hidden</option>
        </select>
    </div>

    <div class="flex items-end gap-3 sm:col-span-2 lg:col-span-4">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.brands.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($brands->total()) }} of {{ number_format($total) }} {{ $total === 1 ? 'brand' : 'brands' }}
    </div>

    @if($brands->isEmpty())
    <p class="p-6 text-sm text-muted">No brands match these filters.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Brand</th>
                    <th class="px-6 py-3 font-semibold">Relationship</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($brands as $brand)
                @php $live = $brand->is_active && $brand->relationship_type; @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($brand->logo)
                            <img src="{{ asset('storage/' . $brand->logo) }}" alt="" class="h-10 w-10 rounded-lg border border-slate-200/70 bg-white object-contain">
                            @else
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-brand text-sm font-bold text-white">{{ mb_substr($brand->name, 0, 1) }}</span>
                            @endif
                            <div>
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $brand->name }}</a>
                                <p class="text-xs text-muted">/brands/{{ $brand->slug }}@if($brand->is_featured) &middot; <span class="font-semibold text-amber-600">Featured</span>@endif</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        @if($brand->relationship_type)
                        <span class="inline-flex rounded-full bg-accent-soft px-2.5 py-1 text-xs font-semibold text-accent">{{ $brand->relationship_label }}</span>
                        @else
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Not set</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        @if($live)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live on website</span>
                        @elseif($brand->is_active)
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Active, needs relationship</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $brand->sort_order }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($live)
                        <a href="{{ route('brands.show', $brand->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $brands->links() }}</div>
    @endif
</div>
@endsection