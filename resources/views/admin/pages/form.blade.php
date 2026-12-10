@extends('layouts.admin')

@php
use App\Support\ContentCheck;

$editing = $page->exists;
$isStatic = $page->type === 'static';
$min = $isStatic ? ContentCheck::MIN_LEGAL : ContentCheck::minLanding();
$currentContent = (string) old('content', $page->content);
$left = ContentCheck::placeholders($currentContent);
@endphp

@section('title', $editing ? 'Edit ' . $page->title : 'Add Landing Page')
@section('heading', $editing ? 'Edit Page' : 'Add Landing Page')

@section('content')
<a href="{{ route('admin.pages.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to pages
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $page->is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($page->is_active)
    Live on the website:
    <a href="{{ $isStatic ? '/' . $page->slug : route('landing.show', $page->slug) }}" target="_blank" rel="noopener" class="underline">/{{ $page->slug }}</a>
    @else
    This page is hidden from the website. Finish the content and tick "Active" to publish it.
    @endif
</p>
@endif

@if($left)
<div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
    <p class="font-semibold">{{ count($left) }} item(s) in the text still need to be filled in:</p>
    <ul class="mt-2 list-disc space-y-1 pl-5">
        @foreach($left as $item)<li>{{ \Illuminate\Support\Str::limit($item, 140) }}</li>@endforeach
    </ul>
    <p class="mt-2">Replace each <code>[[ ... ]]</code> with the real information (and delete the draft notice at the top). The page cannot be made active until none are left.</p>
</div>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" class="space-y-6" action="{{ $editing ? route('admin.pages.update', $page) : route('admin.pages.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Page</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="title" class="field-label">Title *</label>
                <input id="title" name="title" type="text" required maxlength="150" value="{{ old('title', $page->title) }}" class="field-input">
            </div>

            <div>
                <label for="slug" class="field-label">URL name</label>
                @if($isStatic)
                <input id="slug" type="text" value="{{ $page->slug }}" disabled class="field-input bg-surface text-muted">
                <p class="mt-1.5 text-xs text-muted">Fixed. The footer links use this address.</p>
                @else
                <input id="slug" name="slug" type="text" maxlength="170" value="{{ old('slug', $editing ? $page->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the title if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">
                    Public address: <code>/&lt;url-name&gt;</code>, for example <code>/software-company-in-patna</code>.
                    @if($editing)<strong>Changing it changes the web address.</strong>@endif
                </p>
                @endif
            </div>

            @unless($isStatic)
            <div class="sm:col-span-2">
                <label for="location_id" class="field-label">Related location (optional)</label>
                <select id="location_id" name="location_id" class="field-input">
                    <option value="">None</option>
                    @foreach($locations as $location)
                    <option value="{{ $location->id }}" @selected((string) old('location_id', $page->location_id) === (string) $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>
            @endunless

            <div class="sm:col-span-2">
                <label for="summary" class="field-label">{{ $isStatic ? 'Short summary (optional)' : 'Short summary (shown under the page title)' }}</label>
                <textarea id="summary" name="summary" rows="2" maxlength="300" class="field-input">{{ old('summary', $page->summary) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="content" class="field-label">Content</label>
                <textarea id="content" name="content" rows="26" maxlength="60000" class="field-input font-mono">{{ old('content', $page->content) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">
                    <span id="char-count">{{ number_format(ContentCheck::length($currentContent)) }}</span> characters. At least {{ $min }} are needed to go live.
                    Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>. HTML is not allowed.
                </p>
                @unless($isStatic)
                <p class="mt-1.5 text-xs font-medium text-amber-700">Write original, useful text for this topic. Do not copy the same text across pages with only the place or service name changed.</p>
                @endunless
            </div>

            <div class="sm:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $page->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (show on the website)
                </label>
            </div>
        </div>
    </div>

    <details class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm" @if($errors->has('meta_title') || $errors->has('meta_description')) open @endif>
        <summary class="cursor-pointer text-lg font-bold">Search engine (SEO)</summary>
        <p class="mt-2 text-sm text-muted">Optional. If left empty, the title and summary are used.</p>

        <div class="mt-5 space-y-5">
            <div>
                <label for="meta_title" class="field-label">SEO title</label>
                <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $page->meta_title) }}" class="field-input">
            </div>
            <div>
                <label for="meta_description" class="field-label">SEO description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $page->meta_description) }}</textarea>
            </div>
        </div>
    </details>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create page' }}</button>
        <a href="{{ route('admin.pages.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && ! $isStatic && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete page</h2>
    <p class="mt-1 text-sm text-muted">The page is removed. To only hide it, untick "Active" instead.</p>
    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($page->title) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this page</button>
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