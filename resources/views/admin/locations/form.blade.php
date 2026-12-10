@extends('layouts.admin')

@php
$editing = $location->exists;
$currentContent = (string) old('content', $location->content);
@endphp

@section('title', $editing ? 'Edit ' . $location->name : 'Add Location')
@section('heading', $editing ? 'Edit Location' : 'Add Location')

@section('content')
<a href="{{ route('admin.locations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to locations
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $location->is_published ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($location->is_published)
    Live on the website:
    <a href="{{ route('locations.show', $location->slug) }}" target="_blank" rel="noopener" class="underline">/locations/{{ $location->slug }}</a>
    @else
    This location page is not published yet.
    @endif
</p>
@endif

<div class="mt-4 rounded-xl border border-slate-200 bg-white p-4 text-sm text-ink/85">
    <p class="font-semibold text-brand-deep">What makes a good location page</p>
    <p class="mt-1">
        Write something genuinely useful for people in this place: the kinds of businesses, schools, hospitals or offices there,
        how Intenext works with clients there, and examples. At least {{ $min }} characters. The same text with only the place name
        changed will be refused when you publish.
    </p>
</div>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" class="space-y-6" action="{{ $editing ? route('admin.locations.update', $location) : route('admin.locations.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Location</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Name *</label>
                <input id="name" name="name" type="text" required maxlength="100" value="{{ old('name', $location->name) }}" class="field-input">
            </div>

            <div>
                <label for="type" class="field-label">Type *</label>
                <select id="type" name="type" class="field-input">
                    @foreach($types as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $location->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="slug" class="field-label">URL name</label>
                <input id="slug" name="slug" type="text" maxlength="120" value="{{ old('slug', $editing ? $location->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the name if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">
                    Public address: <code>/locations/&lt;url-name&gt;</code>.
                    @if($editing)<strong>Changing it changes the web address.</strong>@endif
                </p>
            </div>

            <div class="sm:col-span-2">
                <label for="introduction" class="field-label">Introduction (shown under the page title)</label>
                <textarea id="introduction" name="introduction" rows="3" maxlength="400" class="field-input">{{ old('introduction', $location->introduction) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="content" class="field-label">Content</label>
                <textarea id="content" name="content" rows="24" maxlength="60000" class="field-input font-mono">{{ old('content', $location->content) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">
                    <span id="char-count">{{ number_format(\App\Support\ContentCheck::length($currentContent)) }}</span> characters. At least {{ $min }} are needed to publish.
                    Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>. HTML is not allowed.
                </p>
            </div>

            <div class="sm:col-span-2">
                <input type="hidden" name="is_published" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_published" value="1" @checked((bool) old('is_published', $location->is_published)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Published (show on the website)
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
                <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $location->meta_title) }}" class="field-input">
            </div>
            <div>
                <label for="meta_description" class="field-label">SEO description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $location->meta_description) }}</textarea>
            </div>
        </div>
    </details>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create location' }}</button>
        <a href="{{ route('admin.locations.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete location</h2>
    <p class="mt-1 text-sm text-muted">The location page is removed. Landing pages linked to it are kept. To only hide it, untick "Published" instead.</p>
    <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($location->name) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this location</button>
    </form>
</section>
@endif
@endsection

@push('scripts')
<script>
    (function() {
        var area = document.getElementById('content');
        var out = document.getElementById('char-count');
        if (!area || !out) return;

        function update() {
            out.textContent = area.value.replace(/<[^>]*>/g, '').trim().length.toLocaleString();
        }
        area.addEventListener('input', update);
        update();
    })();
</script>
@endpush