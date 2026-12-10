@extends('layouts.admin')

@section('title', 'Blog Posts')
@section('heading', 'Blog Posts')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">Only <strong>Published</strong> posts whose date has arrived appear on the website.</p>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.blog_categories.index') }}" class="btn btn-outline !py-2.5">Manage Categories</a>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary !py-2.5">
            <i data-lucide="plus" class="h-4 w-4"></i> Write a Post
        </a>
    </div>
</div>

<div class="mt-5 flex flex-wrap gap-2">
    @foreach(['' => ['All', $counts['all']], 'draft' => ['Draft', $counts['draft']], 'scheduled' => ['Scheduled', $counts['scheduled']], 'published' => ['Published', $counts['published']]] as $key => [$label, $count])
    <a href="{{ $key === '' ? route('admin.blogs.index') : route('admin.blogs.index', ['status' => $key]) }}"
        class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $status === $key ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
        {{ $label }} ({{ number_format($count) }})
    </a>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.blogs.index') }}" class="mt-4 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <input type="hidden" name="status" value="{{ $status }}">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Post title" class="field-input">
    </div>
    <div>
        <label for="category" class="field-label">Category</label>
        <select id="category" name="category" class="field-input">
            <option value="">All categories</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected($cat===(string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.blogs.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($blogs->total()) }} {{ $blogs->total() === 1 ? 'post' : 'posts' }}
    </div>

    @if($blogs->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $counts['all'] === 0 ? 'No posts yet. Write your first post.' : 'No posts match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[56rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Post</th>
                    <th class="px-6 py-3 font-semibold">Category</th>
                    <th class="px-6 py-3 font-semibold">Author</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Date</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($blogs as $blog)
                @php
                $state = $blog->status === 'draft'
                ? 'draft'
                : ($blog->published_at && $blog->published_at->isFuture() ? 'scheduled' : 'published');
                $live = $state === 'published' && $blog->category?->is_active;
                @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($blog->featured_image)
                            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="" class="h-10 w-14 rounded-lg border border-slate-200/70 bg-white object-cover">
                            @else
                            <span class="inline-block h-10 w-14 rounded-lg bg-hero"></span>
                            @endif
                            <div>
                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $blog->title }}</a>
                                <p class="text-xs text-muted">/blog/{{ $blog->slug }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $blog->category?->name }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $blog->author?->name ?? '—' }}</td>
                    <td class="px-6 py-3">
                        @if($state === 'draft')
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Draft</span>
                        @elseif($state === 'scheduled')
                        <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Scheduled</span>
                        @elseif($live)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @else
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Category hidden</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">
                        {{ $blog->published_at ? $blog->published_at->format('d M Y, h:i A') : 'Not set' }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($live)
                        <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @else
                        <a href="{{ route('admin.blogs.preview', $blog) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">Preview</a>
                        @endif
                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $blogs->links() }}</div>
    @endif
</div>
@endsection