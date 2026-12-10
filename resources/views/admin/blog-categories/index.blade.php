@extends('layouts.admin')

@section('title', 'Blog Categories')
@section('heading', 'Blog Categories')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to posts
    </a>
</div>

<p class="mt-4 text-sm text-muted">Hiding a category also hides every post inside it from the website.</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.blog_categories.store') }}"
    class="grid gap-4 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:grid-cols-12">
    @csrf
    <h2 class="text-lg font-bold sm:col-span-12">Add a category</h2>
    <div class="sm:col-span-7">
        <label for="new-name" class="field-label">Name *</label>
        <input id="new-name" name="name" type="text" required maxlength="100" class="field-input">
    </div>
    <div class="flex items-end pb-3 sm:col-span-3">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent"> Active
        </label>
    </div>
    <div class="flex items-end sm:col-span-2">
        <button type="submit" class="btn btn-primary w-full !py-3">Add</button>
    </div>
</form>

<div class="mt-6 space-y-3">
    @forelse($categories as $category)
    <details class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3">
            <span class="font-semibold text-brand-deep">{{ $category->name }}</span>
            <span class="flex items-center gap-3 text-xs text-muted">
                {{ $category->blogs_count }} {{ $category->blogs_count === 1 ? 'post' : 'posts' }}
                <span class="inline-flex rounded-full px-2.5 py-1 font-semibold {{ $category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $category->is_active ? 'Live' : 'Hidden' }}</span>
            </span>
        </summary>

        <form method="POST" action="{{ route('admin.blog_categories.update', $category) }}" class="mt-5 grid gap-4 sm:grid-cols-12">
            @csrf
            @method('PUT')
            <div class="sm:col-span-5">
                <label for="name-{{ $category->id }}" class="field-label">Name</label>
                <input id="name-{{ $category->id }}" name="name" type="text" required maxlength="100" value="{{ $category->name }}" class="field-input">
            </div>
            <div class="sm:col-span-5">
                <label for="slug-{{ $category->id }}" class="field-label">URL name</label>
                <input id="slug-{{ $category->id }}" name="slug" type="text" maxlength="120" value="{{ $category->slug }}" class="field-input">
            </div>
            <div class="flex items-end pb-3 sm:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent"> Active
                </label>
            </div>
            <div class="sm:col-span-12">
                <button type="submit" class="btn btn-outline !py-2">Save category</button>
                <p class="mt-2 text-xs text-muted">Changing the URL name changes the filter link on the Blog page.</p>
            </div>
        </form>

        @if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
        <div class="mt-5 border-t border-slate-200 pt-4">
            @if($category->blogs_count > 0)
            <p class="text-xs text-muted">This category has posts, so it cannot be deleted. Move or delete them first.</p>
            @else
            <form method="POST" action="{{ route('admin.blog_categories.destroy', $category) }}"
                onsubmit="return confirm('Delete {{ addslashes($category->name) }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-full border border-red-200 px-4 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete category</button>
            </form>
            @endif
        </div>
        @endif
    </details>
    @empty
    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">No categories yet. Add one above, then you can write posts.</p>
    @endforelse
</div>
@endsection