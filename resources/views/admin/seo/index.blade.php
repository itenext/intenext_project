@extends('layouts.admin')

@section('title', 'SEO')
@section('heading', 'SEO')

@section('content')
<p class="text-sm text-muted">
    Control how the fixed pages appear in Google and when shared on WhatsApp, Facebook or LinkedIn.
    Leave a box empty to keep the automatic text. Services, industries, projects, brands, blog posts, events and
    pages have their own SEO boxes inside their own forms.
</p>
<p class="mt-2 text-sm text-muted">
    The "search engine visibility" choice applies only on the live website. Your local copy is always hidden from search engines.
</p>

<div class="mt-6 space-y-3">
    @foreach($pages as $key => [$label, $url])
    @php
    $row = $rows[$key] ?? null;
    $bag = $errors->getBag($key);
    @endphp

    <details id="seo-{{ $key }}" class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm" @if($bag->any()) open @endif>
        <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3">
            <span>
                <span class="font-semibold text-brand-deep">{{ $label }}</span>
                <span class="ml-2 text-xs text-muted">{{ $url }}</span>
            </span>
            @if($row)
            <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Customised</span>
            @else
            <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Automatic</span>
            @endif
        </summary>

        @if($bag->any())
        <div role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-700">
            <ul class="list-disc pl-5">@foreach($bag->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.seo.update', $key) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
            @csrf
            @method('PUT')

            <div class="sm:col-span-2">
                <label for="title-{{ $key }}" class="field-label">SEO title</label>
                <input id="title-{{ $key }}" name="meta_title" type="text" maxlength="160" value="{{ $row?->meta_title }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Best under about 60 characters.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="desc-{{ $key }}" class="field-label">SEO description</label>
                <textarea id="desc-{{ $key }}" name="meta_description" rows="3" maxlength="320" class="field-input">{{ $row?->meta_description }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Best under about 160 characters.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="robots-{{ $key }}" class="field-label">Search engine visibility</label>
                <select id="robots-{{ $key }}" name="robots" class="field-input">
                    @foreach($robots as $value => $text)
                    <option value="{{ $value }}" @selected(($row?->robots ?? 'index,follow') === $value)>{{ $text }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="og-{{ $key }}" class="field-label">Share image</label>
                @if($row?->og_image)
                <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-200/70 bg-surface p-3">
                    <img src="{{ asset('storage/' . $row->og_image) }}" alt="Current share image" class="h-16 w-28 rounded-lg bg-white object-cover">
                    <label class="flex items-center gap-2 text-sm text-muted">
                        <input type="checkbox" name="remove_og_image" value="1" class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                        Remove current image
                    </label>
                </div>
                @endif
                <input id="og-{{ $key }}" name="og_image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="field-input !py-2.5">
                <p class="mt-1.5 text-xs text-muted">Shown when the page is shared. Best size about 1200 by 630. Without one, the company logo is used.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
                <button type="submit" class="btn btn-primary !py-2.5">Save</button>
            </div>
        </form>

        @if($row)
        <form method="POST" action="{{ route('admin.seo.destroy', $key) }}" class="mt-3"
            onsubmit="return confirm('Go back to the automatic title and description for this page?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">Reset to automatic</button>
        </form>
        @endif
    </details>
    @endforeach
</div>
@endsection