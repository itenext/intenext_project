@extends('layouts.admin')

@php $editing = $client->exists; @endphp

@section('title', $editing ? 'Edit ' . $client->name : 'Add Client')
@section('heading', $editing ? 'Edit Client' : 'Add Client')

@section('content')
<a href="{{ route('admin.clients.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to clients
</a>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.clients.update', $client) : route('admin.clients.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Client details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Name *</label>
                <input id="name" name="name" type="text" required maxlength="150" value="{{ old('name', $client->name) }}" class="field-input">
            </div>

            <div>
                <label for="industry_id" class="field-label">Industry</label>
                <select id="industry_id" name="industry_id" class="field-input">
                    <option value="">Not set</option>
                    @foreach($industries as $industry)
                    <option value="{{ $industry->id }}" @selected((string) old('industry_id', $client->industry_id) === (string) $industry->id)>{{ $industry->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="website_url" class="field-label">Website</label>
                <input id="website_url" name="website_url" type="url" maxlength="255" value="{{ old('website_url', $client->website_url) }}" placeholder="https://" class="field-input">
                <p class="mt-1.5 text-xs text-muted">If filled, the client's card on the Clients page links to this website.</p>
            </div>

            <div class="sm:col-span-2">
                <x-admin.image-field name="logo" label="Logo" :current="$client->logo" remove-name="remove_logo"
                    help="JPG, PNG or WebP, up to 5 MB. Without a logo, the client's name is shown as text." />
            </div>

            <div>
                <label for="sort_order" class="field-label">Display order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $client->sort_order) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Lower numbers appear first.</p>
            </div>

            <div class="space-y-3 pt-7">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $client->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (show on the website)
                </label>

                <input type="hidden" name="is_featured" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $client->is_featured)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Featured
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create client' }}</button>
        <a href="{{ route('admin.clients.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete client</h2>
    <p class="mt-1 text-sm text-muted">Projects and testimonials linked to this client are kept, but lose the link. The logo stays in the Media Library.</p>
    <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($client->name) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this client</button>
    </form>
</section>
@endif
@endsection