@extends('layouts.admin')

@php
$editing = $career->exists;
$closed = $editing && $career->closing_date && $career->closing_date->lt(today());
$live = $editing && $career->is_active && ! $closed;
@endphp

@section('title', $editing ? 'Edit ' . $career->title : 'Add Job')
@section('heading', $editing ? 'Edit Job' : 'Add Job')

@section('content')
<a href="{{ route('admin.careers.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to careers
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $live ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($live)
    Live on the website:
    <a href="{{ route('careers.show', $career->slug) }}" target="_blank" rel="noopener" class="underline">/careers/{{ $career->slug }}</a>
    @elseif($closed)
    The closing date has passed, so this job is no longer shown. Change the date to reopen it.
    @else
    This job is hidden from the website.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" class="space-y-6" action="{{ $editing ? route('admin.careers.update', $career) : route('admin.careers.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Job details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="title" class="field-label">Job title *</label>
                <input id="title" name="title" type="text" required maxlength="150" value="{{ old('title', $career->title) }}" class="field-input">
            </div>

            <div>
                <label for="slug" class="field-label">URL name</label>
                <input id="slug" name="slug" type="text" maxlength="170" value="{{ old('slug', $editing ? $career->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the title if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Public address: <code>/careers/&lt;url-name&gt;</code>. {{ $editing ? 'Changing it changes the web address.' : '' }}</p>
            </div>

            <div>
                <label for="department" class="field-label">Department</label>
                <input id="department" name="department" type="text" maxlength="100" value="{{ old('department', $career->department) }}" placeholder="For example: Engineering" class="field-input">
            </div>

            <div>
                <label for="location" class="field-label">Location</label>
                <input id="location" name="location" type="text" maxlength="100" value="{{ old('location', $career->location) }}" class="field-input">
            </div>

            <div>
                <label for="employment_type" class="field-label">Job type</label>
                <select id="employment_type" name="employment_type" class="field-input">
                    <option value="">Not set</option>
                    @foreach($types as $type)
                    <option value="{{ $type }}" @selected(old('employment_type', $career->employment_type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="experience" class="field-label">Experience</label>
                <input id="experience" name="experience" type="text" maxlength="100" value="{{ old('experience', $career->experience) }}" placeholder="For example: 1 to 3 years" class="field-input">
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="field-label">About the role *</label>
                <textarea id="description" name="description" rows="10" required minlength="30" maxlength="20000" class="field-input font-mono">{{ old('description', $career->description) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">
                    Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>. HTML is not allowed.
                </p>
            </div>

            <div class="sm:col-span-2">
                <label for="requirements" class="field-label">Requirements</label>
                <textarea id="requirements" name="requirements" rows="8" maxlength="10000" class="field-input font-mono">{{ old('requirements', $career->requirements) }}</textarea>
            </div>

            <div>
                <label for="closing_date" class="field-label">Closing date</label>
                <input id="closing_date" name="closing_date" type="date" value="{{ old('closing_date', $career->closing_date?->format('Y-m-d')) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">The job disappears from the website after this day. Leave empty for no closing date.</p>
            </div>

            <div class="pt-7">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $career->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (show on the website)
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create job' }}</button>
        <a href="{{ route('admin.careers.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing)
<section class="mt-10 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold">Applications ({{ $applicationCount }})</h2>
    @if($applicationCount > 0)
    <a href="{{ route('admin.applications.index', ['career' => $career->id]) }}" class="btn btn-outline mt-4 !py-2.5">View applications for this job</a>
    @else
    <p class="mt-1 text-sm text-muted">No applications yet.</p>
    @endif
</section>

@if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-6 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete job</h2>
    @if($applicationCount > 0)
    <p class="mt-1 text-sm text-muted">This job has applications, so it cannot be deleted. Untick "Active" above to hide it instead.</p>
    @else
    <p class="mt-1 text-sm text-muted">This job has no applications and can be deleted.</p>
    <form method="POST" action="{{ route('admin.careers.destroy', $career) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($career->title) }} permanently?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this job</button>
    </form>
    @endif
</section>
@endif
@endif
@endsection