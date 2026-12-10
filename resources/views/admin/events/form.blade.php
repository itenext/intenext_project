@extends('layouts.admin')

@php $editing = $event->exists; @endphp

@section('title', $editing ? 'Edit ' . $event->title : 'Add Event')
@section('heading', $editing ? 'Edit Event' : 'Add Event')

@section('content')
<a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to events
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $event->is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($event->is_active)
    Live on the website:
    <a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener" class="underline">/events/{{ $event->slug }}</a>
    @else
    This event is hidden from the website. Tick "Active" to publish it.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.events.update', $event) : route('admin.events.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Event details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="title" class="field-label">Title *</label>
                <input id="title" name="title" type="text" required maxlength="200" value="{{ old('title', $event->title) }}" class="field-input">
            </div>

            <div>
                <label for="slug" class="field-label">URL name</label>
                <input id="slug" name="slug" type="text" maxlength="220" value="{{ old('slug', $editing ? $event->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the title if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Public address: <code>/events/&lt;url-name&gt;</code>. {{ $editing ? 'Changing it changes the web address.' : '' }}</p>
            </div>

            <div>
                <label for="start_date" class="field-label">Starts</label>
                <input id="start_date" name="start_date" type="datetime-local" value="{{ old('start_date', $event->start_date?->format('Y-m-d\TH:i')) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Leave empty if the date is not decided yet.</p>
            </div>

            <div>
                <label for="end_date" class="field-label">Ends (optional)</label>
                <input id="end_date" name="end_date" type="datetime-local" value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}" class="field-input">
            </div>

            <div>
                <label for="venue" class="field-label">Venue</label>
                <input id="venue" name="venue" type="text" maxlength="200" value="{{ old('venue', $event->venue) }}" class="field-input">
            </div>

            <div>
                <label for="brand_id" class="field-label">Brand / initiative</label>
                <select id="brand_id" name="brand_id" class="field-input">
                    <option value="">Not linked</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((string) old('brand_id', $event->brand_id) === (string) $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">For example, an event of Bihar Corporate Cricket League or Next Talks.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="registration_url" class="field-label">Registration link</label>
                <input id="registration_url" name="registration_url" type="url" maxlength="255" value="{{ old('registration_url', $event->registration_url) }}" placeholder="https://" class="field-input">
                <p class="mt-1.5 text-xs text-muted">If filled, a "Register" button appears on the event page.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="field-label">Description</label>
                <textarea id="description" name="description" rows="10" maxlength="20000" class="field-input font-mono">{{ old('description', $event->description) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">
                    Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>. HTML is not allowed.
                </p>
            </div>

            <div class="sm:col-span-2">
                <x-admin.image-field name="image" label="Event image" :current="$event->image" remove-name="remove_image"
                    help="JPG, PNG or WebP, up to 5 MB. A wide image (about 16:10) looks best." />
            </div>

            <div class="space-y-3 sm:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $event->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (show on the website)
                </label>

                <input type="hidden" name="is_featured" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $event->is_featured)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Featured
                </label>
            </div>
        </div>
    </div>

    <details class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm" @if($errors->has('meta_title') || $errors->has('meta_description')) open @endif>
        <summary class="cursor-pointer text-lg font-bold">Search engine (SEO)</summary>
        <p class="mt-2 text-sm text-muted">Optional. If left empty, a title and description are created automatically.</p>

        <div class="mt-5 space-y-5">
            <div>
                <label for="meta_title" class="field-label">SEO title</label>
                <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $event->meta_title) }}" class="field-input">
            </div>
            <div>
                <label for="meta_description" class="field-label">SEO description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $event->meta_description) }}</textarea>
            </div>
        </div>
    </details>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create event' }}</button>
        <a href="{{ route('admin.events.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete event</h2>
    <p class="mt-1 text-sm text-muted">The event page is removed. The image stays in the Media Library. To only hide it, untick "Active" instead.</p>
    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($event->title) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this event</button>
    </form>
</section>
@endif
@endsection