@extends('layouts.admin')

@php $editing = $industry->exists; @endphp

@section('title', $editing ? 'Edit ' . $industry->name : 'Add Industry')
@section('heading', $editing ? 'Edit Industry' : 'Add Industry')

@section('content')
<a href="{{ route('admin.industries.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to industries
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $industry->is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($industry->is_active)
    Live on the website:
    <a href="{{ route('industries.show', $industry->slug) }}" target="_blank" rel="noopener" class="underline">/industries/{{ $industry->slug }}</a>
    @if(blank($industry->description))
    <br>It is kept out of Google until you add a description.
    @endif
    @else
    This industry is hidden from the website.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.industries.update', $industry) : route('admin.industries.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <x-admin.content-fields :item="$industry" :icons="$icons" :editing="$editing" url-prefix="/industries/"
        description-note="Without a description, this page stays out of Google search results." />

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create industry' }}</button>
        <a href="{{ route('admin.industries.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete industry</h2>
    <p class="mt-1 text-sm text-muted">The industry page is removed. Clients and projects are kept, but lose the industry link.</p>
    <form method="POST" action="{{ route('admin.industries.destroy', $industry) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($industry->name) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this industry</button>
    </form>
</section>
@endif
@endsection