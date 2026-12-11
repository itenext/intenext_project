@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold text-brand">{{ $batch->exists ? 'Edit batch' : 'Add batch' }}</h1>

<form method="POST" action="{{ $batch->exists ? route('admin.batches.update', $batch) : route('admin.batches.store') }}"
    class="mt-6 max-w-2xl space-y-5 rounded-xl border border-gray-200 bg-white p-6">
    @csrf
    @if($batch->exists) @method('PUT') @endif

    <div>
        <label class="text-sm font-semibold">Course *</label>
        <select name="course_id" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
            <option value="">Select a training course</option>
            @foreach($courses as $c)
            <option value="{{ $c->id }}" @selected(old('course_id', $batch->course_id) == $c->id)>{{ $c->title }}</option>
            @endforeach
        </select>
        @error('course_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="text-sm font-semibold">Batch name *</label>
        <input name="name" value="{{ old('name', $batch->name) }}" required maxlength="150" placeholder="e.g. January 2027 Morning Batch"
            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="text-sm font-semibold">Start date</label>
            <input type="date" name="start_date" value="{{ old('start_date', $batch->start_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
            @error('start_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-semibold">End date</label>
            <input type="date" name="end_date" value="{{ old('end_date', $batch->end_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
            @error('end_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Timing</label>
        <input name="timing" value="{{ old('timing', $batch->timing) }}" maxlength="150" placeholder="e.g. Mon–Fri, 10:00 AM – 12:00 PM"
            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="text-sm font-semibold">Seats (blank = no limit)</label>
            <input type="number" min="1" name="seats" value="{{ old('seats', $batch->seats) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
            @error('seats')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-semibold">Batch fee (blank = course fee)</label>
            <input type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $batch->fee) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
            @error('fee')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Status *</label>
        <select name="status" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
            @foreach(\App\Models\TrainingBatch::STATUSES as $k => $label)
            <option value="{{ $k }}" @selected(old('status', $batch->status) === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-muted">Sirf "Open for admission" batch website ke Apply form mein dikhte hain.</p>
    </div>

    <label class="flex items-center gap-2 text-sm font-semibold">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $batch->is_active))> Active
    </label>

    <div class="flex gap-3">
        <button class="btn btn-primary">Save batch</button>
        <a href="{{ route('admin.batches.index') }}" class="btn btn-outline">Cancel</a>
    </div>
</form>
@endsection