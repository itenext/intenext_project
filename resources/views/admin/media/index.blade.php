@extends('layouts.admin')

@section('title', 'Media Library')
@section('heading', 'Media Library')

@section('content')
@if($errors->any())
<div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
    <ul class="list-disc pl-5">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data"
    class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
    @csrf
    <h2 class="text-lg font-bold">Upload images</h2>
    <p class="mt-1 text-sm text-muted">JPG, PNG or WebP, up to 5 MB each and 10 at a time. Images are optimised and converted to WebP automatically.</p>

    <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <div>
            <label for="files" class="field-label">Images</label>
            <input id="files" name="files[]" type="file" multiple required
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="field-input !py-2.5">
        </div>
        <div>
            <label for="alt_text" class="field-label">Alt text (optional)</label>
            <input id="alt_text" name="alt_text" type="text" maxlength="200" value="{{ old('alt_text') }}"
                placeholder="Short description for screen readers and SEO" class="field-input">
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-5">
        <i data-lucide="upload" class="h-4 w-4"></i> Upload
    </button>
</form>

<form method="GET" action="{{ route('admin.media.index') }}" class="mt-6 flex flex-wrap items-end gap-3">
    <div class="min-w-[16rem] flex-1">
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="File name or alt text" class="field-input">
    </div>
    <button type="submit" class="btn btn-outline !py-3">Search</button>
    @if($q !== '')
    <a href="{{ route('admin.media.index') }}" class="pb-3 text-sm font-semibold text-muted hover:text-brand">Reset</a>
    @endif
</form>

<p class="mt-5 text-sm text-muted">{{ number_format($media->total()) }} {{ $media->total() === 1 ? 'image' : 'images' }}</p>

@if($media->isEmpty())
<p class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-muted">
    {{ $q !== '' ? 'No images match your search.' : 'No images yet. Upload your first one above.' }}
</p>
@else
<div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
    @foreach($media as $item)
    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="aspect-[4/3] bg-surface">
            <img src="{{ $item->url }}" alt="{{ $item->alt_text ?: $item->file_name }}"
                loading="lazy" class="h-full w-full object-contain">
        </div>

        <div class="p-4">
            <p class="truncate text-sm font-semibold text-brand-deep" title="{{ $item->file_name }}">{{ $item->file_name }}</p>
            <p class="mt-0.5 text-xs text-muted">
                {{ $item->width }}×{{ $item->height }} &middot; {{ number_format($item->size / 1024) }} KB
                @if($item->collection !== 'library') &middot; {{ $item->collection }} @endif
            </p>
            <p class="mt-0.5 text-xs text-muted">
                {{ $item->created_at->format('d M Y') }}@if($item->uploader) &middot; {{ $item->uploader->name }}@endif
            </p>
            @if($item->alt_text)
            <p class="mt-1 truncate text-xs text-ink/70" title="{{ $item->alt_text }}">Alt: {{ $item->alt_text }}</p>
            @else
            <p class="mt-1 text-xs font-medium text-amber-600">No alt text</p>
            @endif

            <div class="mt-3 flex flex-wrap gap-2">
                <button type="button" data-copy="/storage/{{ $item->path }}"
                    class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-brand transition hover:border-brand">Copy link</button>
                <a href="{{ $item->url }}" target="_blank" rel="noopener"
                    class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-brand transition hover:border-brand">Open</a>
            </div>

            <details class="mt-3 rounded-xl border border-slate-200/70 bg-surface/60 p-3">
                <summary class="cursor-pointer text-xs font-semibold text-accent">Edit, replace or delete</summary>

                <form method="POST" action="{{ route('admin.media.update', $item) }}" class="mt-3 space-y-2">
                    @csrf
                    @method('PUT')
                    <label for="alt-{{ $item->id }}" class="field-label !text-xs">Alt text</label>
                    <input id="alt-{{ $item->id }}" name="alt_text" type="text" maxlength="200"
                        value="{{ $item->alt_text }}" class="field-input !py-2 !text-xs">
                    <button type="submit" class="rounded-full bg-brand px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-deep">Save alt text</button>
                </form>

                <form method="POST" action="{{ route('admin.media.replace', $item) }}" enctype="multipart/form-data" class="mt-4 space-y-2 border-t border-slate-200 pt-3">
                    @csrf
                    <label for="file-{{ $item->id }}" class="field-label !text-xs">Replace image</label>
                    <input id="file-{{ $item->id }}" name="file" type="file" required
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="field-input !py-1.5 !text-xs">
                    <button type="submit" class="rounded-full border border-brand px-4 py-1.5 text-xs font-semibold text-brand transition hover:bg-brand hover:text-white">Replace</button>
                </form>

                <form method="POST" action="{{ route('admin.media.destroy', $item) }}" class="mt-4 border-t border-slate-200 pt-3"
                    onsubmit="return confirm('Delete this image permanently? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-full border border-red-200 px-4 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete image</button>
                </form>
            </details>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-8">{{ $media->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('[data-copy]');
        if (!btn) return;

        var text = btn.getAttribute('data-copy');
        var done = function() {
            var old = btn.textContent;
            btn.textContent = 'Copied';
            setTimeout(function() {
                btn.textContent = old;
            }, 1500);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done);
        } else {
            var t = document.createElement('textarea');
            t.value = text;
            document.body.appendChild(t);
            t.select();
            try {
                document.execCommand('copy');
                done();
            } catch (err) {}
            document.body.removeChild(t);
        }
    });
</script>
@endpush