@extends('layouts.admin')

@php $editing = $member->exists; @endphp

@section('title', $editing ? 'Edit ' . $member->name : 'Add Team Member')
@section('heading', $editing ? 'Edit Team Member' : 'Add Team Member')

@section('content')
<a href="{{ route('admin.team.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to team
</a>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.team.update', $member) : route('admin.team.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Member details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Name *</label>
                <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $member->name) }}" class="field-input">
            </div>
            <div>
                <label for="designation" class="field-label">Designation</label>
                <input id="designation" name="designation" type="text" maxlength="120" value="{{ old('designation', $member->designation) }}" class="field-input">
            </div>

            <div class="sm:col-span-2">
                <label for="bio" class="field-label">Short bio</label>
                <textarea id="bio" name="bio" rows="4" maxlength="600" class="field-input">{{ old('bio', $member->bio) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Plain text, up to 600 characters.</p>
            </div>

            <div>
                <label for="email" class="field-label">Email (internal)</label>
                <input id="email" name="email" type="email" maxlength="190" value="{{ old('email', $member->email) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">For your records. It is not shown on the website.</p>
            </div>
            <div>
                <label for="linkedin_url" class="field-label">LinkedIn</label>
                <input id="linkedin_url" name="linkedin_url" type="url" maxlength="255" value="{{ old('linkedin_url', $member->linkedin_url) }}" placeholder="https://" class="field-input">
            </div>

            <div class="sm:col-span-2">
                <x-admin.image-field name="photo" label="Photo" :current="$member->photo" remove-name="remove_photo"
                    help="JPG, PNG or WebP, up to 5 MB. A square photo of the face looks best." />
            </div>

            <div>
                <label for="sort_order" class="field-label">Display order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $member->sort_order) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Lower numbers appear first.</p>
            </div>

            <div class="pt-7">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $member->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (show on the website)
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Add member' }}</button>
        <a href="{{ route('admin.team.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete team member</h2>
    <p class="mt-1 text-sm text-muted">To only hide the person, untick "Active" instead.</p>
    <form method="POST" action="{{ route('admin.team.destroy', $member) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($member->name) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this member</button>
    </form>
</section>
@endif
@endsection