@extends('layouts.admin')

@section('title', 'Service Categories')
@section('heading', 'Service Categories')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to services
    </a>
    <a href="{{ route('admin.services.categories.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Category
    </a>
</div>

<p class="mt-4 text-sm text-muted">Hiding a category also hides every service inside it from the website.</p>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    @if($categories->isEmpty())
    <p class="p-6 text-sm text-muted">No categories yet.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[44rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Category</th>
                    <th class="px-6 py-3 font-semibold">Services</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($categories as $category)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.services.categories.edit', $category) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $category->name }}</a>
                        <p class="text-xs text-muted">/services/{{ $category->slug }}</p>
                    </td>
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.services.index', ['category' => $category->id]) }}" class="font-semibold text-accent hover:underline">{{ $category->services_count }}</a>
                    </td>
                    <td class="px-6 py-3">
                        @if($category->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $category->sort_order }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($category->is_active)
                        <a href="{{ route('services.category', $category->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.services.categories.edit', $category) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection