@extends('layouts.admin')

@php $editing = $project->exists; @endphp

@section('title', $editing ? 'Edit ' . $project->title : 'Add Project')
@section('heading', $editing ? 'Edit Project' : 'Add Project')

@section('content')
<a href="{{ route('admin.portfolio.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to portfolio
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $project->is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($project->is_active)
    Live on the website:
    <a href="{{ route('portfolio.show', $project->slug) }}" target="_blank" rel="noopener" class="underline">/portfolio/{{ $project->slug }}</a>
    @else
    This project is hidden from the website. Tick "Active" to publish it.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.portfolio.update', $project) : route('admin.portfolio.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Project details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="title" class="field-label">Title *</label>
                <input id="title" name="title" type="text" required maxlength="150" value="{{ old('title', $project->title) }}" class="field-input">
            </div>

            <div>
                <label for="slug" class="field-label">URL name</label>
                <input id="slug" name="slug" type="text" maxlength="170" value="{{ old('slug', $editing ? $project->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the title if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Public address: <code>/portfolio/&lt;url-name&gt;</code>. {{ $editing ? 'Changing it changes the web address.' : '' }}</p>
            </div>

            <div>
                <label for="project_category_id" class="field-label">Category *</label>
                <select id="project_category_id" name="project_category_id" required class="field-input">
                    <option value="">Choose a category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('project_category_id', $project->project_category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="industry_id" class="field-label">Industry</label>
                <select id="industry_id" name="industry_id" class="field-input">
                    <option value="">Not set</option>
                    @foreach($industries as $industry)
                    <option value="{{ $industry->id }}" @selected((string) old('industry_id', $project->industry_id) === (string) $industry->id)>{{ $industry->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="client_id" class="field-label">Client</label>
                <select id="client_id" name="client_id" class="field-input">
                    <option value="">Not linked</option>
                    @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected((string) old('client_id', $project->client_id) === (string) $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="brand_id" class="field-label">Brand / initiative</label>
                <select id="brand_id" name="brand_id" class="field-input">
                    <option value="">Not linked</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((string) old('brand_id', $project->brand_id) === (string) $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">For projects that are one of your own brands, like PatnaKart.</p>
            </div>

            <div class="sm:col-span-2">
                <input type="hidden" name="show_client_name" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="show_client_name" value="1" @checked((bool) old('show_client_name', $project->show_client_name)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Show the client name on the website
                </label>
                <p class="mt-1.5 text-xs text-muted">Tick this only if the client has allowed you to name them. Otherwise the client stays private.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="short_description" class="field-label">Short description</label>
                <textarea id="short_description" name="short_description" rows="3" maxlength="300" class="field-input">{{ old('short_description', $project->short_description) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Shown on project cards. Up to 300 characters.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="field-label">About the project</label>
                <textarea id="description" name="description" rows="8" maxlength="20000" class="field-input font-mono">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="case_study" class="field-label">Case study</label>
                <textarea id="case_study" name="case_study" rows="8" maxlength="30000" class="field-input font-mono">{{ old('case_study', $project->case_study) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">The challenge, what you built, and how. Optional.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="results" class="field-label">Results and outcomes</label>
                <textarea id="results" name="results" rows="5" maxlength="5000" class="field-input font-mono">{{ old('results', $project->results) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Write only results you can stand behind. Formatting for the three boxes above: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>. HTML is not allowed.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="technologies" class="field-label">Technologies used</label>
                <textarea id="technologies" name="technologies" rows="3" maxlength="1000" class="field-input"
                    placeholder="Laravel, MySQL, Tailwind CSS">{{ old('technologies', is_array($project->technologies) ? implode(', ', $project->technologies) : '') }}</textarea>
                <p class="mt-1.5 text-xs text-muted">One per line or separated by commas. Up to 15.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="project_url" class="field-label">Project link</label>
                <input id="project_url" name="project_url" type="url" maxlength="255" value="{{ old('project_url', $project->project_url) }}" placeholder="https://" class="field-input">
                <p class="mt-1.5 text-xs text-muted">If filled, a "Visit Project" button appears.</p>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Thumbnail and visibility</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-admin.image-field name="thumbnail" label="Thumbnail" :current="$project->thumbnail" remove-name="remove_thumbnail"
                    help="JPG, PNG or WebP, up to 5 MB. A wide image (about 16:10) looks best. Without one, a blue placeholder is shown." />
            </div>

            <div>
                <label for="sort_order" class="field-label">Display order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $project->sort_order) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Lower numbers appear first.</p>
            </div>

            <div class="space-y-3 pt-7">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $project->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (show on the website)
                </label>

                <input type="hidden" name="is_featured" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $project->is_featured)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Featured (shown on the homepage)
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
                <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $project->meta_title) }}" class="field-input">
            </div>
            <div>
                <label for="meta_description" class="field-label">SEO description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $project->meta_description) }}</textarea>
            </div>
        </div>
    </details>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create project' }}</button>
        <a href="{{ route('admin.portfolio.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing)
<section id="gallery" class="mt-10 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold">Gallery</h2>
    <p class="mt-1 text-sm text-muted">Screenshots and photos shown on the project page. Up to 20 images.</p>

    <form method="POST" action="{{ route('admin.portfolio.gallery.store', $project) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
        @csrf
        <div>
            <label for="gallery_files" class="field-label">Add images</label>
            <input id="gallery_files" name="files[]" type="file" multiple required
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="field-input !py-2.5">
        </div>
        <div>
            <label for="gallery_alt" class="field-label">Alt text (optional)</label>
            <input id="gallery_alt" name="alt_text" type="text" maxlength="200" placeholder="{{ $project->title }}" class="field-input">
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="btn btn-outline !py-2.5"><i data-lucide="upload" class="h-4 w-4"></i> Upload to gallery</button>
        </div>
    </form>

    @if($project->media->isEmpty())
    <p class="mt-6 text-sm text-muted">No gallery images yet.</p>
    @else
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($project->media as $image)
        <div class="overflow-hidden rounded-xl border border-slate-200/70">
            <img src="{{ $image->url }}" alt="{{ $image->alt_text ?: $project->title }}" loading="lazy" class="aspect-[4/3] w-full bg-surface object-cover">
            <div class="flex items-center justify-between gap-2 p-2">
                <span class="truncate text-xs text-muted" title="{{ $image->alt_text }}">{{ $image->alt_text ?: 'No alt text' }}</span>
                <form method="POST" action="{{ route('admin.portfolio.gallery.destroy', [$project, $image]) }}"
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
    <h2 class="text-lg font-bold text-red-700">Delete project</h2>
    <p class="mt-1 text-sm text-muted">This removes the project and its gallery images. The thumbnail stays in the Media Library. To only hide it, untick "Active" instead.</p>
    <form method="POST" action="{{ route('admin.portfolio.destroy', $project) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($project->title) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this project</button>
    </form>
</section>
@endif
@else
<p class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">
    Save the project first. You can then add gallery images from the edit page.
</p>
@endif
@endsection