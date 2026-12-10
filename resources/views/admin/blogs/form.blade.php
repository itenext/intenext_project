@extends('layouts.admin')

@php
$editing = $blog->exists;
$state = $blog->status === 'draft'
? 'draft'
: ($blog->published_at && $blog->published_at->isFuture() ? 'scheduled' : 'published');
$live = $editing && $state === 'published' && $blog->category?->is_active;
$noCategories = $categories->isEmpty();
@endphp

@section('title', $editing ? 'Edit ' . $blog->title : 'Write a Post')
@section('heading', $editing ? 'Edit Post' : 'Write a Post')

@section('content')
<a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to posts
</a>

@if($noCategories)
<p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm font-medium text-amber-800">
    You need at least one category before writing a post.
    <a href="{{ route('admin.blog_categories.index') }}" class="underline">Create a category</a>.
</p>
@endif

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $live ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($live)
    Live on the website:
    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" rel="noopener" class="underline">/blog/{{ $blog->slug }}</a>
    @elseif($state === 'draft')
    This post is a draft and is not visible on the website.
    <a href="{{ route('admin.blogs.preview', $blog) }}" target="_blank" rel="noopener" class="underline">Preview it</a>
    @elseif($state === 'scheduled')
    Scheduled. It will appear on the website on {{ $blog->published_at->format('d M Y, h:i A') }}.
    <a href="{{ route('admin.blogs.preview', $blog) }}" target="_blank" rel="noopener" class="underline">Preview it</a>
    @else
    This post is published, but its category is hidden, so it is hidden too.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Post</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="field-label">Title *</label>
                <input id="title" name="title" type="text" required maxlength="200" value="{{ old('title', $blog->title) }}" class="field-input">
            </div>

            <div>
                <label for="blog_category_id" class="field-label">Category *</label>
                <select id="blog_category_id" name="blog_category_id" required class="field-input">
                    <option value="">Choose a category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('blog_category_id', $blog->blog_category_id) === (string) $category->id)>
                        {{ $category->name }}{{ $category->is_active ? '' : ' (hidden)' }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="author_id" class="field-label">Author</label>
                <select id="author_id" name="author_id" class="field-input">
                    @foreach($authors as $author)
                    <option value="{{ $author->id }}" @selected((string) old('author_id', $blog->author_id) === (string) $author->id)>{{ $author->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">The author's name is shown on the post.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="slug" class="field-label">URL name</label>
                <input id="slug" name="slug" type="text" maxlength="190" value="{{ old('slug', $editing ? $blog->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the title if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">
                    Public address: <code>/blog/&lt;url-name&gt;</code>.
                    @if($editing)
                    <strong>Changing it changes the web address</strong>, so old links and Google results to this post will stop working.
                    @else
                    Lowercase letters, numbers and hyphens only.
                    @endif
                </p>
            </div>

            <div class="sm:col-span-2">
                <label for="excerpt" class="field-label">Excerpt</label>
                <textarea id="excerpt" name="excerpt" rows="3" maxlength="400" class="field-input">{{ old('excerpt', $blog->excerpt) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">A short summary shown on blog cards and used for Google if no SEO description is set. Up to 400 characters.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="content" class="field-label">Content *</label>
                <textarea id="content" name="content" rows="22" required maxlength="60000" class="field-input font-mono">{{ old('content', $blog->content) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">
                    Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>, a blank line between paragraphs.
                    For an image from the Media Library, press "Copy link" there and write <code>![alt text](/storage/...)</code>. HTML is not allowed.
                </p>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Featured image and publishing</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-admin.image-field name="featured_image" label="Featured image" :current="$blog->featured_image" remove-name="remove_featured_image"
                    help="JPG, PNG or WebP, up to 5 MB. A wide image (about 16:10) looks best. Also used when the post is shared on social media." />
            </div>

            <div>
                <label for="status" class="field-label">Status *</label>
                <select id="status" name="status" class="field-input">
                    @foreach(\App\Models\Blog::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $blog->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">A post needs at least 200 characters of content to be published.</p>
            </div>

            <div>
                <label for="published_at" class="field-label">Publish date and time</label>
                <input id="published_at" name="published_at" type="datetime-local"
                    value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">
                    Leave empty to publish now. Choose a future date with "Published" to schedule the post.
                </p>
            </div>
        </div>
    </div>

    <details class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm" @if($errors->has('meta_title') || $errors->has('meta_description')) open @endif>
        <summary class="cursor-pointer text-lg font-bold">Search engine (SEO)</summary>
        <p class="mt-2 text-sm text-muted">Optional. If left empty, the title and excerpt are used.</p>

        <div class="mt-5 space-y-5">
            <div>
                <label for="meta_title" class="field-label">SEO title</label>
                <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $blog->meta_title) }}" class="field-input">
            </div>
            <div>
                <label for="meta_description" class="field-label">SEO description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>
        </div>
    </details>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary" @disabled($noCategories)>{{ $editing ? 'Save changes' : 'Save post' }}</button>
        @if($editing)
        <a href="{{ route('admin.blogs.preview', $blog) }}" target="_blank" rel="noopener" class="btn btn-outline !py-2.5">Preview</a>
        @endif
        <a href="{{ route('admin.blogs.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
    @if($editing)
    <p class="text-xs text-muted">Preview shows the last saved version. Save your changes first.</p>
    @endif
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete post</h2>
    <p class="mt-1 text-sm text-muted">The post is removed. The featured image stays in the Media Library. To only hide it, set the status to Draft instead.</p>
    <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" class="mt-4"
        onsubmit="return confirm('Delete this post permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this post</button>
    </form>
</section>
@endif
@endsection