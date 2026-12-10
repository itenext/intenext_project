@extends('layouts.admin')

@section('title', 'College Workshops')
@section('heading', 'College Workshops')

@section('content')
<p class="text-sm text-muted">
    Topics and packages shown on the College Workshops page. Workshops are arranged by quotation, so there is no online checkout.
</p>

<div class="mt-5"><x-admin.errors /></div>

{{-- ============ Topics ============ --}}
<h2 class="mt-6 text-xl font-bold">Workshop topics</h2>

<form method="POST" action="{{ route('admin.workshops.topics.store') }}"
    class="mt-3 grid gap-4 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:grid-cols-12">
    @csrf
    <h3 class="text-base font-bold sm:col-span-12">Add a topic</h3>
    <div class="sm:col-span-5">
        <label for="topic-name" class="field-label">Name *</label>
        <input id="topic-name" name="name" type="text" required maxlength="120" class="field-input">
    </div>
    <div class="sm:col-span-3">
        <label for="topic-icon" class="field-label">Icon</label>
        <select id="topic-icon" name="icon" class="field-input">
            <option value="">Default</option>
            @foreach($icons as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
        </select>
    </div>
    <div class="sm:col-span-2">
        <label for="topic-order" class="field-label">Order</label>
        <input id="topic-order" name="sort_order" type="number" min="0" max="9999" value="{{ $nextTopicOrder }}" class="field-input">
    </div>
    <div class="flex items-end pb-3 sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent"> Active
        </label>
    </div>
    <div class="sm:col-span-12">
        <label for="topic-desc" class="field-label">Short description (optional)</label>
        <input id="topic-desc" name="short_description" type="text" maxlength="300" class="field-input">
    </div>
    <div class="sm:col-span-12"><button type="submit" class="btn btn-primary !py-2.5">Add topic</button></div>
</form>

<div class="mt-4 space-y-3">
    @forelse($topics as $topic)
    <details class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3">
            <span class="flex items-center gap-3 font-semibold text-brand-deep">
                <i data-lucide="{{ $topic->icon ?: 'sparkles' }}" class="h-4 w-4 text-accent"></i>{{ $topic->name }}
            </span>
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $topic->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $topic->is_active ? 'Live' : 'Hidden' }}</span>
        </summary>

        <form method="POST" action="{{ route('admin.workshops.topics.update', $topic) }}" class="mt-5 grid gap-4 sm:grid-cols-12">
            @csrf
            @method('PUT')
            <div class="sm:col-span-5">
                <label for="tn-{{ $topic->id }}" class="field-label">Name</label>
                <input id="tn-{{ $topic->id }}" name="name" type="text" required maxlength="120" value="{{ $topic->name }}" class="field-input">
            </div>
            <div class="sm:col-span-4">
                <label for="ts-{{ $topic->id }}" class="field-label">URL name</label>
                <input id="ts-{{ $topic->id }}" name="slug" type="text" maxlength="150" value="{{ $topic->slug }}" class="field-input">
            </div>
            <div class="sm:col-span-3">
                <label for="to-{{ $topic->id }}" class="field-label">Order</label>
                <input id="to-{{ $topic->id }}" name="sort_order" type="number" min="0" max="9999" value="{{ $topic->sort_order }}" class="field-input">
            </div>
            <div class="sm:col-span-4">
                <label for="ti-{{ $topic->id }}" class="field-label">Icon</label>
                <select id="ti-{{ $topic->id }}" name="icon" class="field-input">
                    <option value="">Default</option>
                    @foreach($icons as $value => $label)<option value="{{ $value }}" @selected($topic->icon === $value)>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div class="sm:col-span-6">
                <label for="td-{{ $topic->id }}" class="field-label">Short description</label>
                <input id="td-{{ $topic->id }}" name="short_description" type="text" maxlength="300" value="{{ $topic->short_description }}" class="field-input">
            </div>
            <div class="flex items-end pb-3 sm:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked($topic->is_active) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent"> Active
                </label>
            </div>
            <div class="sm:col-span-12"><button type="submit" class="btn btn-outline !py-2">Save topic</button></div>
        </form>

        @if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
        <form method="POST" action="{{ route('admin.workshops.topics.destroy', $topic) }}" class="mt-4 border-t border-slate-200 pt-4"
            onsubmit="return confirm('Delete {{ addslashes($topic->name) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-full border border-red-200 px-4 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete topic</button>
        </form>
        @endif
    </details>
    @empty
    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">No topics yet.</p>
    @endforelse
</div>

{{-- ============ Packages ============ --}}
<h2 class="mt-12 text-xl font-bold">Workshop packages</h2>
@unless($canPrice)
<p class="mt-2 text-sm text-muted">Only an Admin or Super Admin can change fees.</p>
@endunless

<form method="POST" action="{{ route('admin.workshops.packages.store') }}"
    class="mt-3 grid gap-4 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:grid-cols-12">
    @csrf
    <h3 class="text-base font-bold sm:col-span-12">Add a package</h3>
    <div class="sm:col-span-4">
        <label for="pk-name" class="field-label">Name *</label>
        <input id="pk-name" name="name" type="text" required maxlength="120" class="field-input">
    </div>
    <div class="sm:col-span-3">
        <label for="pk-duration" class="field-label">Duration *</label>
        <input id="pk-duration" name="duration_label" type="text" required maxlength="60" placeholder="1 Day" class="field-input">
    </div>
    @if($canPrice)
    <div class="sm:col-span-3">
        <label for="pk-fee" class="field-label">Starting fee (₹)</label>
        <input id="pk-fee" name="starting_fee" type="number" min="0" max="1000000" step="0.01" class="field-input">
    </div>
    @endif
    <div class="sm:col-span-2">
        <label for="pk-order" class="field-label">Order</label>
        <input id="pk-order" name="sort_order" type="number" min="0" max="9999" value="{{ $nextPackageOrder }}" class="field-input">
    </div>
    <div class="sm:col-span-9">
        <label for="pk-desc" class="field-label">Description (optional)</label>
        <input id="pk-desc" name="description" type="text" maxlength="400" class="field-input">
    </div>
    <div class="flex items-end pb-3 sm:col-span-3">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent"> Active
        </label>
    </div>
    <div class="sm:col-span-12"><button type="submit" class="btn btn-primary !py-2.5">Add package</button></div>
</form>

<div class="mt-4 space-y-3">
    @forelse($packages as $package)
    <details class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3">
            <span class="font-semibold text-brand-deep">{{ $package->name }} <span class="ml-2 text-xs font-normal text-muted">{{ $package->duration_label }}</span></span>
            <span class="flex items-center gap-3 text-xs">
                <span class="font-semibold text-brand-deep">{{ $package->fee_label ?? 'On request' }}</span>
                <span class="inline-flex rounded-full px-2.5 py-1 font-semibold {{ $package->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $package->is_active ? 'Live' : 'Hidden' }}</span>
            </span>
        </summary>

        <form method="POST" action="{{ route('admin.workshops.packages.update', $package) }}" class="mt-5 grid gap-4 sm:grid-cols-12">
            @csrf
            @method('PUT')
            <div class="sm:col-span-4">
                <label for="pn-{{ $package->id }}" class="field-label">Name</label>
                <input id="pn-{{ $package->id }}" name="name" type="text" required maxlength="120" value="{{ $package->name }}" class="field-input">
            </div>
            <div class="sm:col-span-3">
                <label for="pd-{{ $package->id }}" class="field-label">Duration</label>
                <input id="pd-{{ $package->id }}" name="duration_label" type="text" required maxlength="60" value="{{ $package->duration_label }}" class="field-input">
            </div>
            @if($canPrice)
            <div class="sm:col-span-3">
                <label for="pf-{{ $package->id }}" class="field-label">Starting fee (₹)</label>
                <input id="pf-{{ $package->id }}" name="starting_fee" type="number" min="0" max="1000000" step="0.01" value="{{ $package->starting_fee }}" class="field-input">
            </div>
            @endif
            <div class="sm:col-span-2">
                <label for="po-{{ $package->id }}" class="field-label">Order</label>
                <input id="po-{{ $package->id }}" name="sort_order" type="number" min="0" max="9999" value="{{ $package->sort_order }}" class="field-input">
            </div>
            <div class="sm:col-span-6">
                <label for="ps-{{ $package->id }}" class="field-label">URL name</label>
                <input id="ps-{{ $package->id }}" name="slug" type="text" maxlength="150" value="{{ $package->slug }}" class="field-input">
            </div>
            <div class="sm:col-span-6">
                <label for="pe-{{ $package->id }}" class="field-label">Description</label>
                <input id="pe-{{ $package->id }}" name="description" type="text" maxlength="400" value="{{ $package->description }}" class="field-input">
            </div>
            <div class="flex items-end pb-3 sm:col-span-12">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked($package->is_active) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent"> Active
                </label>
            </div>
            <div class="sm:col-span-12"><button type="submit" class="btn btn-outline !py-2">Save package</button></div>
        </form>

        @if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
        <form method="POST" action="{{ route('admin.workshops.packages.destroy', $package) }}" class="mt-4 border-t border-slate-200 pt-4"
            onsubmit="return confirm('Delete {{ addslashes($package->name) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-full border border-red-200 px-4 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete package</button>
        </form>
        @endif
    </details>
    @empty
    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">No packages yet.</p>
    @endforelse
</div>
@endsection