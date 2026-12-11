@extends('layouts.admin')

@section('content')
<a href="{{ route('admin.training_enquiries.index') }}" class="text-sm font-semibold text-brand">&larr; All applications</a>
<h1 class="mt-2 text-2xl font-bold text-brand">{{ $application->name }}</h1>

@if(session('success'))<div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="font-bold">Details</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div>
                <dt class="text-muted">Course</dt>
                <dd class="font-semibold">{{ $application->course?->title }}</dd>
            </div>
            <div>
                <dt class="text-muted">Email</dt>
                <dd><a class="text-brand" href="mailto:{{ $application->email }}">{{ $application->email }}</a></dd>
            </div>
            <div>
                <dt class="text-muted">Mobile</dt>
                <dd><a class="text-brand" href="tel:{{ preg_replace('/[^\d+]/', '', $application->phone) }}">{{ $application->phone }}</a></dd>
            </div>
            <div>
                <dt class="text-muted">City</dt>
                <dd>{{ $application->city ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-muted">Qualification</dt>
                <dd>{{ $application->qualification ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-muted">Message</dt>
                <dd class="whitespace-pre-line">{{ $application->message ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-muted">Applied on</dt>
                <dd>{{ $application->created_at->format('d M Y, h:i A') }}</dd>
            </div>
            @if($application->admitted_at)<div>
                <dt class="text-muted">Admitted on</dt>
                <dd>{{ $application->admitted_at->format('d M Y') }}</dd>
            </div>@endif
        </dl>
    </div>

    <form method="POST" action="{{ route('admin.training_enquiries.update', $application) }}" class="space-y-5 rounded-xl border border-gray-200 bg-white p-6">
        @csrf @method('PUT')
        <h2 class="font-bold">Admission</h2>

        <div>
            <label class="text-sm font-semibold">Status</label>
            <select name="status" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                @foreach(\App\Models\TrainingApplication::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(old('status', $application->status) === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-semibold">Batch</label>
            <select name="batch_id" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                <option value="">No batch</option>
                @foreach($batches as $b)
                <option value="{{ $b->id }}" @selected(old('batch_id', $application->batch_id) == $b->id)>
                    {{ $b->name }}{{ $b->start_date ? ' (' . $b->start_date->format('d M Y') . ')' : '' }}
                </option>
                @endforeach
            </select>
            @error('batch_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            <p class="mt-1 text-xs text-muted">"Admitted" ke liye batch zaroori hai. Seats full hon to save nahi hoga.</p>
        </div>

        <div>
            <label class="text-sm font-semibold">Internal notes</label>
            <textarea name="admin_notes" rows="5" maxlength="3000" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('admin_notes', $application->admin_notes) }}</textarea>
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>

<form method="POST" action="{{ route('admin.training_enquiries.destroy', $application) }}" class="mt-6" onsubmit="return confirm('Delete this application permanently?')">
    @csrf @method('DELETE')
    <button class="text-sm font-semibold text-red-600">Delete application</button>
</form>
@endsection