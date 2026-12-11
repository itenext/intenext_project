@extends('layouts.admin')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-brand">Training Batches</h1>
    <a href="{{ route('admin.batches.create') }}" class="btn btn-primary">Add batch</a>
</div>

<form method="GET" class="mt-4 flex gap-3">
    <select name="course" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">All courses</option>
        @foreach($courses as $c)<option value="{{ $c->id }}" @selected($courseId==$c->id)>{{ $c->title }}</option>@endforeach
    </select>
    <button class="btn btn-primary">Filter</button>
</form>

@if(session('success'))<div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</div>@endif

<div class="mt-6 overflow-x-auto rounded-xl border border-gray-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left text-muted">
            <tr>
                <th class="p-3">Batch</th>
                <th class="p-3">Course</th>
                <th class="p-3">Dates</th>
                <th class="p-3">Timing</th>
                <th class="p-3">Seats</th>
                <th class="p-3">Fee</th>
                <th class="p-3">Status</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($batches as $b)
            <tr class="border-t border-gray-100">
                <td class="p-3 font-semibold">{{ $b->name }} @unless($b->is_active)<span class="text-xs text-muted">(inactive)</span>@endunless</td>
                <td class="p-3">{{ $b->course?->title }}</td>
                <td class="p-3">{{ $b->start_date?->format('d M Y') ?: '-' }}@if($b->end_date) – {{ $b->end_date->format('d M Y') }}@endif</td>
                <td class="p-3">{{ $b->timing ?: '-' }}</td>
                <td class="p-3">{{ $b->admitted_count }}{{ $b->seats ? ' / ' . $b->seats : '' }} admitted<br><span class="text-xs text-muted">{{ $b->applications_count }} applied</span></td>
                <td class="p-3">{{ $b->effective_fee !== null ? \App\Support\Money::inr($b->effective_fee) : 'On request' }}</td>
                <td class="p-3">{{ \App\Models\TrainingBatch::STATUSES[$b->status] ?? $b->status }}</td>
                <td class="p-3">
                    <div class="flex gap-3">
                        <a href="{{ route('admin.batches.edit', $b) }}" class="font-semibold text-brand">Edit</a>
                        <a href="{{ route('admin.attendance.index', ['batch' => $b->id]) }}" class="font-semibold text-brand">Attendance</a>
                        <form method="POST" action="{{ route('admin.batches.destroy', $b) }}" onsubmit="return confirm('Delete this batch?')">
                            @csrf @method('DELETE')
                            <button class="font-semibold text-red-600">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="p-6 text-center text-muted">No batches yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $batches->links() }}</div>
@endsection