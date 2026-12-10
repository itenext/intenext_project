@extends('layouts.admin')

@php
$editing = $brand->exists;
$live = $editing && $brand->is_active && $brand->relationship_type;
@endphp

@section('title', $editing ? 'Edit ' . $brand->name : 'Add Brand')
@section('heading', $editing ? 'Edit Brand' : 'Add Brand')

@section('content')
<a href="{{ route('admin.brands.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to brands
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $live ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($live)
    This brand is live on the website:
    <a href="{{ route('brands.show', $brand->slug) }}" target="_blank" rel="noopener" class="underline">/brands/{{ $brand->slug }}</a>
    @elseif($brand->is_active)
    This brand is active but has no relationship set, so it is still hidden from the website.
    @else
    This brand is hidden from the website. Set its relationship and tick "Active" to publish it.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data"
    action="{{ $editing ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" class="space-y-6">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Brand details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Name *</label>
                <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $brand->name) }}" class="field-input">
            </div>

            <div>
                <label for="slug" class="field-label">URL name</label>
                <input id="slug" name="slug" type="text" maxlength="150" value="{{ old('slug', $editing ? $brand->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the name if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">{{ $editing ? 'Changing this changes the public web address of the brand.' : 'Lowercase letters, numbers and hyphens only.' }}</p>
            </div>

            <div>
                <label for="relationship_type" class="field-label">Relationship with Intenext</label>
                <select id="relationship_type" name="relationship_type" class="field-input">
                    <option value="">Not set</option>
                    @foreach($relationships as $value => $label)
                    <option value="{{ $value }}" @selected(old('relationship_type', $brand->relationship_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">Choose carefully. This is shown publicly, and not every brand is a client.</p>
            </div>

            <div>
                <label for="category" class="field-label">Category</label>
                <input id="category" name="category" type="text" maxlength="100" value="{{ old('category', $brand->category) }}"
                    placeholder="For example: E-commerce, News, Sports, Cyber security" class="field-input">
            </div>

            <div class="sm:col-span-2">
                <label for="website_url" class="field-label">Website</label>
                <input id="website_url" name="website_url" type="url" maxlength="255" value="{{ old('website_url', $brand->website_url) }}"
                    placeholder="https://" class="field-input">
            </div>

            <div class="sm:col-span-2">
                <label for="short_description" class="field-label">Short description</label>
                <textarea id="short_description" name="short_description" rows="3" maxlength="300" class="field-input">{{ old('short_description', $brand->short_description) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Shown on brand cards. Up to 300 characters.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="field-label">Detailed description</label>
                <textarea id="description" name="description" rows="12" maxlength="20000" class="field-input font-mono">{{ old('description', $brand->description) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">
                    Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>.
                    HTML is not allowed.
                </p>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Logo and display</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-admin.image-field name="logo" label="Logo" :current="$brand->logo" remove-name="remove_logo"
                    help="JPG, PNG or WebP, up to 5 MB. It is optimised automatically and also appears in the Media Library." />
            </div>

            <div>
                <label for="sort_order" class="field-label">Display order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $brand->sort_order) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Lower numbers appear first.</p>
            </div>

            <div class="space-y-3 pt-7">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $brand->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (show on the website)
                </label>

                <input type="hidden" name="is_featured" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $brand->is_featured)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Featured (shown first)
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
                <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $brand->meta_title) }}" class="field-input">
            </div>
            <div>
                <label for="meta_description" class="field-label">SEO description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $brand->meta_description) }}</textarea>
            </div>
        </div>
    </details>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create brand' }}</button>
        <a href="{{ route('admin.brands.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

{{-- Gallery and delete are separate forms, so they sit outside the main form. --}}
@if($editing)
<section id="gallery" class="mt-10 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold">Gallery</h2>
    <p class="mt-1 text-sm text-muted">Project or brand images shown on the brand page. Up to 20 images.</p>

    <form method="POST" action="{{ route('admin.brands.gallery.store', $brand) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
        @csrf
        <div>
            <label for="gallery_files" class="field-label">Add images</label>
            <input id="gallery_files" name="files[]" type="file" multiple required
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="field-input !py-2.5">
        </div>
        <div>
            <label for="gallery_alt" class="field-label">Alt text (optional)</label>
            <input id="gallery_alt" name="alt_text" type="text" maxlength="200" placeholder="{{ $brand->name }}" class="field-input">
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="btn btn-outline !py-2.5"><i data-lucide="upload" class="h-4 w-4"></i> Upload to gallery</button>
        </div>
    </form>

    @if($brand->media->isEmpty())
    <p class="mt-6 text-sm text-muted">No gallery images yet.</p>
    @else
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($brand->media as $image)
        <div class="overflow-hidden rounded-xl border border-slate-200/70">
            <img src="{{ $image->url }}" alt="{{ $image->alt_text ?: $brand->name }}" loading="lazy" class="aspect-[4/3] w-full bg-surface object-cover">
            <div class="flex items-center justify-between gap-2 p-2">
                <span class="truncate text-xs text-muted" title="{{ $image->alt_text }}">{{ $image->alt_text ?: 'No alt text' }}</span>
                <form method="POST" action="{{ route('admin.brands.gallery.destroy', [$brand, $image]) }}"
                    onsubmit="return confirm('Remove this image from the gallery?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Remove</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</section>

@if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-6 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete brand</h2>
    <p class="mt-1 text-sm text-muted">
        This removes the brand and its gallery images. Any projects or events linked to it are kept, but lose the link. The logo stays in the Media Library.
    </p>
    <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($brand->name) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this brand</button>
    </form>
</section>
@endif
@else
<p class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">
    Save the brand first. You can then add gallery images from the edit page.
</p>
@endif
@endsection