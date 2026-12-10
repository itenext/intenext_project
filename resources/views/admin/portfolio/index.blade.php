@extends('layouts.admin')

@section('title', 'Portfolio')
@section('heading', 'Portfolio')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">A project appears on the website when it is <strong>Active</strong>.</p>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.portfolio.categories.index') }}" class="btn btn-outline !py-2.5">Manage Categories</a>
        <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary !py-2.5">
            <i data-lucide="plus" class="h-4 w-4"></i> Add Project
        </a>
    </div>
</div>

<form method="GET" action="{{ route('admin.portfolio.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Project title" class="field-input">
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
            <option value="featured" @selected($status==='featured' )>Featured</option>
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.portfolio.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($projects->total()) }} of {{ number_format($total) }} {{ $total === 1 ? 'project' : 'projects' }}
    </div>

    @if($projects->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $total === 0 ? 'No projects yet. Add your first project.' : 'No projects match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Project</th>
                    <th class="px-6 py-3 font-semibold">Category</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($projects as $project)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="" class="h-10 w-14 rounded-lg border border-slate-200/70 bg-white object-cover">
                            @else
                            <span class="inline-block h-10 w-14 rounded-lg bg-hero"></span>
                            @endif
                            <div>
                                <a href="{{ route('admin.portfolio.edit', $project) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $project->title }}</a>
                                <p class="text-xs text-muted">/portfolio/{{ $project->slug }}@if($project->is_featured) &middot; <span class="font-semibold text-amber-600">Featured</span>@endif</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $project->category?->name }}</td>
                    <td class="px-6 py-3">
                        @if($project->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $project->sort_order }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($project->is_active)
                        <a href="{{ route('portfolio.show', $project->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.portfolio.edit', $project) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $projects->links() }}</div>
    @endif
</div>
@endsection