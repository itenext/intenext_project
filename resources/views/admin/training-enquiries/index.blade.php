@extends('layouts.admin')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-brand">Training Enquiries</h1>
    <a href="{{ route('admin.training_enquiries.export', $filters) }}" class="btn btn-outline">Export CSV</a>
</div>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email, mobile" class="w-full rounded-lg border border-gray-300 px-3 py-2 sm:w-64">
    <select name="status" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">All statuses</option>
        @foreach(\App\Models\TrainingApplication::STATUSES as $k => $label)
        <option value="{{ $k }}" @selected(($filters['status'] ?? '' )===$k)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="course" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">All courses</option>
        @foreach($courses as $c)<option value="{{ $c->id }}" @selected(($filters['course'] ?? '' )==$c->id)>{{ $c->title }}</option>@endforeach
    </select>
    <select name="batch" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">All batches</option>
        @foreach($batches as $b)<option value="{{ $b->id }}" @selected(($filters['batch'] ?? '' )==$b->id)>{{ $b->name }}</option>@endforeach
    </select>
    <button class="btn btn-primary">Filter</button>
</form>

@if(session('success'))<div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif

<div class="mt-6 overflow-x-auto rounded-xl border border-gray-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left text-muted">
            <tr>
                <th class="p-3">Date</th>
                <th class="p-3">Student</th>
                <th class="p-3">Course</th>
                <th class="p-3">Batch</th>
                <th class="p-3">Status</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($applications as $a)
            <tr class="border-t border-gray-100">
                <td class="p-3">{{ $a->created_at->format('d M Y') }}</td>
                <td class="p-3 font-semibold">{{ $a->name }}<br><span class="text-xs font-normal text-muted">{{ $a->phone }} &middot; {{ $a->email }}</span></td>
                <td class="p-3">{{ $a->course?->title }}</td>
                <td class="p-3">{{ $a->batch?->name ?: '-' }}</td>
                <td class="p-3">{{ \App\Models\TrainingApplication::STATUSES[$a->status] ?? $a->status }}</td>
                <td class="p-3"><a href="{{ route('admin.training_enquiries.show', $a) }}" class="font-semibold text-brand">Open</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-muted">No applications found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $applications->links() }}</div>
@endsection