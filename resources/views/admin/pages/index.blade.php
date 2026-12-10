@extends('layouts.admin')

@section('title', 'Pages')
@section('heading', 'Pages')

@php
use App\Support\ContentCheck;
$min = ContentCheck::minLanding();
@endphp

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">A page goes live only when it is finished: real content, no <code>[[ ]]</code> items left.</p>
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Landing Page
    </a>
</div>

<h2 class="mt-8 text-lg font-bold">Legal pages</h2>
<div class="mt-3 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    @if($legal->isEmpty())
    <p class="p-6 text-sm text-muted">Legal pages are not set up yet. Run the legal pages seeder (see the setup steps).</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[40rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Page</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($legal as $page)
                @php
                $chars = ContentCheck::length($page->content);
                $left = count(ContentCheck::placeholders($page->content));
                @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.pages.edit', $page) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $page->title }}</a>
                        <p class="text-xs text-muted">/{{ $page->slug }}</p>
                    </td>
                    <td class="px-6 py-3">
                        @if($page->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @elseif($chars === 0)
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Empty</span>
                        @elseif($left > 0)
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Draft: {{ $left }} item(s) to fill in</span>
                        @else
                        <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Ready to publish</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($page->is_active)
                        <a href="/{{ $page->slug }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.pages.edit', $page) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<h2 class="mt-10 text-lg font-bold">SEO landing pages</h2>
<p class="mt-1 text-sm text-muted">Each needs at least {{ $min }} characters of original content to go live.</p>

<div class="mt-3 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    @if($landing->isEmpty())
    <p class="p-6 text-sm text-muted">No landing pages yet.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Page</th>
                    <th class="px-6 py-3 font-semibold">Length</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($landing as $page)
                @php $chars = ContentCheck::length($page->content); @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.pages.edit', $page) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $page->title }}</a>
                        <p class="text-xs text-muted">/{{ $page->slug }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ number_format($chars) }} / {{ $min }}</td>
                    <td class="px-6 py-3">
                        @if($page->is_active && $chars >= $min)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @elseif($page->is_active)
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Live but not indexed (too short)</span>
                        @elseif($chars === 0)
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Empty, hidden</span>
                        @elseif($chars < $min)
                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Hidden, too short</span>
                            @else
                            <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Hidden, ready to publish</span>
                            @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($page->is_active)
                        <a href="{{ route('landing.show', $page->slug) }}" target="_blank" rel="noopener" class="mr-4 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <a href="{{ route('admin.pages.edit', $page) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection