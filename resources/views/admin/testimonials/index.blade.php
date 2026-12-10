@extends('layouts.admin')

@section('title', 'Testimonials')
@section('heading', 'Testimonials')

@php
$badge = [
'pending' => 'bg-amber-100 text-amber-700',
'approved' => 'bg-emerald-100 text-emerald-700',
'rejected' => 'bg-slate-200 text-slate-700',
];
@endphp

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">Only <strong>Approved</strong> testimonials appear on the website.</p>
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Testimonial
    </a>
</div>

<div class="mt-5 flex flex-wrap gap-2">
    <a href="{{ route('admin.testimonials.index') }}"
        class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $status === '' ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
        All ({{ number_format($allCount) }})
    </a>
    @foreach(\App\Models\Testimonial::STATUSES as $key => $label)
    <a href="{{ route('admin.testimonials.index', ['status' => $key]) }}"
        class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $status === $key ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
        {{ $label }} ({{ number_format($counts[$key] ?? 0) }})
    </a>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.testimonials.index') }}" class="mt-4 flex flex-wrap items-end gap-3">
    <input type="hidden" name="status" value="{{ $status }}">
    <div class="min-w-[16rem] flex-1">
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Name, company or text" class="field-input">
    </div>
    <button type="submit" class="btn btn-outline !py-3">Search</button>
    @if($q !== '')<a href="{{ route('admin.testimonials.index', ['status' => $status]) }}" class="pb-3 text-sm font-semibold text-muted hover:text-brand">Reset</a>@endif
</form>

@if($testimonials->isEmpty())
<p class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-muted">
    {{ $allCount === 0 ? 'No testimonials yet. Add real feedback you have received, with the client\'s permission.' : 'No testimonials match these filters.' }}
</p>
@else
<div class="mt-5 space-y-4">
    @foreach($testimonials as $t)
    <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                @if($t->photo)
                <img src="{{ asset('storage/' . $t->photo) }}" alt="" class="h-11 w-11 rounded-full object-cover">
                @else
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-brand text-sm font-bold text-white">{{ mb_substr($t->author_name, 0, 1) }}</span>
                @endif
                <div>
                    <a href="{{ route('admin.testimonials.edit', $t) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $t->author_name }}</a>
                    <p class="text-xs text-muted">{{ collect([$t->designation, $t->company])->filter()->implode(', ') ?: '—' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if($t->rating)<span class="text-xs font-semibold text-amber-600">{{ $t->rating }}/5</span>@endif
                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$t->status] ?? 'bg-slate-100 text-slate-700' }}">{{ \App\Models\Testimonial::STATUSES[$t->status] ?? $t->status }}</span>
            </div>
        </div>

        <p class="mt-4 text-sm leading-relaxed text-ink/85">{{ \Illuminate\Support\Str::limit($t->content, 260) }}</p>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            @foreach(['approved' => ['Approve', 'bg-emerald-600 text-white hover:bg-emerald-700 border-emerald-600'], 'rejected' => ['Reject', 'border-slate-300 text-slate-700 hover:bg-slate-700 hover:text-white'], 'pending' => ['Set to pending', 'border-amber-300 text-amber-700 hover:bg-amber-500 hover:text-white']] as $value => [$label, $style])
            @if($t->status !== $value)
            <form method="POST" action="{{ route('admin.testimonials.status', $t) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $value }}">
                <button type="submit" class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $style }}">{{ $label }}</button>
            </form>
            @endif
            @endforeach
            <a href="{{ route('admin.testimonials.edit', $t) }}" class="ml-auto text-sm font-semibold text-accent hover:underline">Edit</a>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-6">{{ $testimonials->links() }}</div>
@endif
@endsection