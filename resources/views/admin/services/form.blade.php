@extends('layouts.admin')

@php
$editing = $service->exists;
$live = $editing && $service->is_active && $service->category?->is_active;
$hasContent = filled($service->description) || ! empty($service->features);
@endphp

@section('title', $editing ? 'Edit ' . $service->name : 'Add Service')
@section('heading', $editing ? 'Edit Service' : 'Add Service')

@section('content')
<a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to services
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $live ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($live)
    Live on the website:
    <a href="{{ route('services.show', [$service->category->slug, $service->slug]) }}" target="_blank" rel="noopener" class="underline">/services/{{ $service->category->slug }}/{{ $service->slug }}</a>
    @unless($hasContent)
    <br>It is kept out of Google until you add a description or features.
    @endunless
    @elseif(! $service->is_active)
    This service is hidden from the website.
    @else
    Its category is hidden, so this service is hidden too.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.services.update', $service) : route('admin.services.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <x-admin.content-fields :item="$service" :icons="$icons" :editing="$editing" url-prefix="/services/&lt;category&gt;/"
        description-note="Without a description or features, this page stays out of Google search results.">
        <x-slot:extra>
            <div>
                <label for="service_category_id" class="field-label">Category *</label>
                <select id="service_category_id" name="service_category_id" required class="field-input">
                    <option value="">Choose a category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('service_category_id', $service->service_category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">Moving a service to another category changes its web address.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="features" class="field-label">Key features</label>
                <textarea id="features" name="features" rows="6" maxlength="4000" class="field-input"
                    placeholder="One feature per line">{{ old('features', is_array($service->features) ? implode("\n", $service->features) : '') }}</textarea>
                <p class="mt-1.5 text-xs text-muted">One feature per line, up to 20, each up to 120 characters. Shown as a checklist on the service page.</p>
            </div>
        </x-slot:extra>
    </x-admin.content-fields>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create service' }}</button>
        <a href="{{ route('admin.services.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete service</h2>
    <p class="mt-1 text-sm text-muted">
        The service page is removed. Enquiries about this service are kept, but lose the service link.
    </p>
    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($service->name) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this service</button>
    </form>
</section>
@endif
@endsection