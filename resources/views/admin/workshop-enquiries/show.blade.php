@extends('layouts.admin')

@section('content')
<a href="{{ route('admin.workshop_enquiries.index') }}" class="text-sm font-semibold text-brand">&larr; All enquiries</a>
<h1 class="mt-2 text-2xl font-bold text-brand">{{ $enquiry->college_name }}</h1>

@if(session('success'))<div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</div>@endif

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="font-bold">Details</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div>
                <dt class="text-muted">Institution</dt>
                <dd class="font-semibold">{{ $enquiry->college_name }} ({{ ucfirst($enquiry->institution_type) }})</dd>
            </div>
            <div>
                <dt class="text-muted">Address</dt>
                <dd class="whitespace-pre-line">{{ $enquiry->address }}</dd>
            </div>
            <div>
                <dt class="text-muted">Contact person</dt>
                <dd>{{ $enquiry->contact_person }}@if($enquiry->designation), {{ $enquiry->designation }}@endif</dd>
            </div>
            <div>
                <dt class="text-muted">Email</dt>
                <dd><a class="text-brand" href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd>
            </div>
            <div>
                <dt class="text-muted">Mobile</dt>
                <dd><a class="text-brand" href="tel:{{ preg_replace('/[^\d+]/', '', $enquiry->phone) }}">{{ $enquiry->phone }}</a></dd>
            </div>
            <div>
                <dt class="text-muted">Topic</dt>
                <dd class="font-semibold">{{ $enquiry->topic_name }}</dd>
            </div>
            <div>
                <dt class="text-muted">Duration / package</dt>
                <dd>{{ $enquiry->duration ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-muted">Students</dt>
                <dd>{{ $enquiry->students_count ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-muted">Preferred date</dt>
                <dd>{{ $enquiry->preferred_date?->format('d M Y') ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-muted">Requirements</dt>
                <dd class="whitespace-pre-line">{{ $enquiry->requirements ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-muted">Received</dt>
                <dd>{{ $enquiry->created_at->format('d M Y, h:i A') }}</dd>
            </div>
        </dl>
    </div>

    <form method="POST" action="{{ route('admin.workshop_enquiries.update', $enquiry) }}" class="space-y-5 rounded-xl border border-gray-200 bg-white p-6">
        @csrf @method('PUT')
        <h2 class="font-bold">Follow-up</h2>
        <div>
            <label class="text-sm font-semibold">Status</label>
            <select name="status" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                @foreach(\App\Models\WorkshopEnquiry::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(old('status', $enquiry->status) === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-semibold">Internal notes</label>
            <textarea name="admin_notes" rows="6" maxlength="3000" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>

<div class="mt-8 rounded-xl border border-gray-200 bg-white p-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-bold">Quotations</h2>
        <a href="{{ route('admin.quotations.create', $enquiry) }}" class="btn btn-primary">Create quotation</a>
    </div>

    @forelse($enquiry->quotations as $q)
    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4 text-sm">
        <div>
            <p class="font-semibold">{{ $q->quotation_no }}</p>
            <p class="text-muted">{{ \App\Support\Money::inr($q->total) }} &middot; {{ \App\Models\WorkshopQuotation::STATUSES[$q->status] }}@if($q->valid_until) &middot; valid until {{ $q->valid_until->format('d M Y') }}@endif</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.quotations.pdf', $q) }}" class="font-semibold text-brand">PDF</a>
            <a href="{{ route('admin.quotations.edit', $q) }}" class="font-semibold text-brand">Edit</a>
        </div>
    </div>
    @empty
    <p class="mt-4 text-sm text-muted">No quotation yet.</p>
    @endforelse
</div>

<form method="POST" action="{{ route('admin.workshop_enquiries.destroy', $enquiry) }}" class="mt-6" onsubmit="return confirm('Delete this enquiry permanently?')">
    @csrf @method('DELETE')
    <button class="text-sm font-semibold text-red-600">Delete enquiry</button>
</form>
@endsection