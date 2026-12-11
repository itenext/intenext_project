@extends('layouts.admin')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-brand">Workshop Enquiries</h1>
    <a href="{{ route('admin.workshop_enquiries.export', $filters) }}" class="btn btn-outline">Export CSV</a>
</div>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search college, person, email, mobile" class="w-full rounded-lg border border-gray-300 px-3 py-2 sm:w-72">
    <select name="status" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">All statuses</option>
        @foreach(\App\Models\WorkshopEnquiry::STATUSES as $k => $label)
        <option value="{{ $k }}" @selected(($filters['status'] ?? '' )===$k)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="type" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">Government & Private</option>
        <option value="government" @selected(($filters['type'] ?? '' )==='government' )>Government</option>
        <option value="private" @selected(($filters['type'] ?? '' )==='private' )>Private</option>
    </select>
    <button class="btn btn-primary">Filter</button>
</form>

@if(session('success'))<div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif

<div class="mt-6 overflow-x-auto rounded-xl border border-gray-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left text-muted">
            <tr>
                <th class="p-3">Date</th>
                <th class="p-3">College</th>
                <th class="p-3">Topic</th>
                <th class="p-3">Students</th>
                <th class="p-3">Status</th>
                <th class="p-3">Quotes</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($enquiries as $e)
            <tr class="border-t border-gray-100">
                <td class="p-3">{{ $e->created_at->format('d M Y') }}</td>
                <td class="p-3 font-semibold">{{ $e->college_name }} <span class="text-xs font-normal text-muted">({{ ucfirst($e->institution_type) }})</span><br>
                    <span class="text-xs font-normal text-muted">{{ $e->contact_person }} &middot; {{ $e->phone }}</span>
                </td>
                <td class="p-3">{{ $e->topic_name }}@if($e->duration)<br><span class="text-xs text-muted">{{ $e->duration }}</span>@endif</td>
                <td class="p-3">{{ $e->students_count ?: '-' }}</td>
                <td class="p-3">{{ \App\Models\WorkshopEnquiry::STATUSES[$e->status] ?? $e->status }}</td>
                <td class="p-3">{{ $e->quotations_count }}</td>
                <td class="p-3"><a href="{{ route('admin.workshop_enquiries.show', $e) }}" class="font-semibold text-brand">Open</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="p-6 text-center text-muted">No enquiries found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enquiries->links() }}</div>
@endsection