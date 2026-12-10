@extends('layouts.admin')

@php $editing = $testimonial->exists; @endphp

@section('title', $editing ? 'Edit testimonial' : 'Add Testimonial')
@section('heading', $editing ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
<a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to testimonials
</a>

<p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm font-medium text-amber-800">
    Add only real feedback you have actually received, and only with the person's permission to publish it.
</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Testimonial</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="author_name" class="field-label">Person's name *</label>
                <input id="author_name" name="author_name" type="text" required maxlength="120" value="{{ old('author_name', $testimonial->author_name) }}" class="field-input">
            </div>
            <div>
                <label for="designation" class="field-label">Designation</label>
                <input id="designation" name="designation" type="text" maxlength="120" value="{{ old('designation', $testimonial->designation) }}" class="field-input">
            </div>
            <div>
                <label for="company" class="field-label">Company / organisation</label>
                <input id="company" name="company" type="text" maxlength="150" value="{{ old('company', $testimonial->company) }}" class="field-input">
            </div>
            <div>
                <label for="client_id" class="field-label">Linked client (optional)</label>
                <select id="client_id" name="client_id" class="field-input">
                    <option value="">Not linked</option>
                    @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected((string) old('client_id', $testimonial->client_id) === (string) $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="content" class="field-label">Testimonial text *</label>
                <textarea id="content" name="content" rows="6" required minlength="10" maxlength="1500" class="field-input">{{ old('content', $testimonial->content) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Plain text, up to 1500 characters. Use the person's own words.</p>
            </div>

            <div>
                <label for="rating" class="field-label">Rating</label>
                <select id="rating" name="rating" class="field-input">
                    <option value="">No rating</option>
                    @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected((string) old('rating', $testimonial->rating) === (string) $i)>{{ $i }} / 5</option>
                    @endfor
                </select>
                <p class="mt-1.5 text-xs text-muted">Only if the person gave a rating.</p>
            </div>

            <div>
                <label for="status" class="field-label">Status *</label>
                <select id="status" name="status" class="field-input">
                    @foreach(\App\Models\Testimonial::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $testimonial->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">Only "Approved" is shown on the website.</p>
            </div>

            <div class="sm:col-span-2">
                <x-admin.image-field name="photo" label="Photo (optional)" :current="$testimonial->photo" remove-name="remove_photo"
                    help="JPG, PNG or WebP, up to 5 MB. Shown only on the Testimonials page." />
            </div>

            <div>
                <label for="sort_order" class="field-label">Display order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $testimonial->sort_order) }}" class="field-input">
            </div>

            <div class="pt-7">
                <input type="hidden" name="is_featured" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $testimonial->is_featured)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Featured
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Save testimonial' }}</button>
        <a href="{{ route('admin.testimonials.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete testimonial</h2>
    <p class="mt-1 text-sm text-muted">To only hide it, set the status to Rejected or Pending instead.</p>
    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="mt-4"
        onsubmit="return confirm('Delete this testimonial permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this testimonial</button>
    </form>
</section>
@endif
@endsection