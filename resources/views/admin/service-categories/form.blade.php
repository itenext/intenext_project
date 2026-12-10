@extends('layouts.admin')

@php
$editing = $category->exists;
$serviceCount = $editing ? $category->services()->count() : 0;
@endphp

@section('title', $editing ? 'Edit ' . $category->name : 'Add Category')
@section('heading', $editing ? 'Edit Category' : 'Add Category')

@section('content')
<a href="{{ route('admin.services.categories.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to categories
</a>

@if($editing && $category->is_active)
<p class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">
    Live on the website:
    <a href="{{ route('services.category', $category->slug) }}" target="_blank" rel="noopener" class="underline">/services/{{ $category->slug }}</a>
</p>
@elseif($editing)
<p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm font-medium text-amber-800">
    This category is hidden, so its {{ $serviceCount }} service(s) are hidden too.
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.services.categories.update', $category) : route('admin.services.categories.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <x-admin.content-fields :item="$category" :icons="$icons" :editing="$editing" url-prefix="/services/"
        active-note="Turning this off also hides every service in this category." />

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create category' }}</button>
        <a href="{{ route('admin.services.categories.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing)
<section class="mt-10 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold">Services in this category ({{ $serviceCount }})</h2>
    <a href="{{ route('admin.services.create', ['category' => $category->id]) }}" class="btn btn-outline mt-4 !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add a service here
    </a>
    @if($serviceCount > 0)
    <a href="{{ route('admin.services.index', ['category' => $category->id]) }}" class="ml-3 text-sm font-semibold text-accent hover:underline">View all</a>
    @endif
</section>

@if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-6 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete category</h2>
    @if($serviceCount > 0)
    <p class="mt-1 text-sm text-muted">This category has {{ $serviceCount }} service(s). Move or delete them first, then it can be deleted.</p>
    @else
    <p class="mt-1 text-sm text-muted">This category is empty and can be deleted.</p>
    <form method="POST" action="{{ route('admin.services.categories.destroy', $category) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($category->name) }} permanently?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this category</button>
    </form>
    @endif
</section>
@endif
@endif
@endsection