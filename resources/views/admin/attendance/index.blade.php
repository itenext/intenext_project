@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold text-brand">Attendance</h1>

<form method="GET" class="mt-4 flex flex-wrap items-end gap-3">
    <div>
        <label class="text-sm font-semibold">Batch</label>
        <select name="batch" class="mt-1 rounded-lg border border-gray-300 px-3 py-2">
            <option value="">Select a batch</option>
            @foreach($batches as $b)
            <option value="{{ $b->id }}" @selected($batch && $batch->id === $b->id)>{{ $b->name }} – {{ $b->course?->title }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-semibold">Date</label>
        <input type="date" name="date" value="{{ $date }}" max="{{ now()->toDateString() }}" class="mt-1 rounded-lg border border-gray-300 px-3 py-2">
    </div>
    <button class="btn btn-primary">Open</button>
</form>

@if(session('success'))<div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>@endif

@if($batch)
@if($students->isEmpty())
<p class="mt-6 rounded-xl border border-dashed border-gray-300 bg-white p-6 text-muted">
    No admitted students in this batch yet. Mark applications as "Admitted" in Training Enquiries first.
</p>
@else
<form method="POST" action="{{ route('admin.attendance.store') }}" class="mt-6">
    @csrf
    <input type="hidden" name="batch_id" value="{{ $batch->id }}">
    <input type="hidden" name="date" value="{{ $date }}">

    <p class="mb-3 text-sm text-muted">{{ $batch->name }} &middot; {{ date('d M Y', strtotime($date)) }} &middot; {{ $summary['held'] }} class day(s) recorded so far</p>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-muted">
                <tr>
                    <th class="p-3">Student</th>
                    <th class="p-3">Present</th>
                    <th class="p-3">Absent</th>
                    <th class="p-3">Leave</th>
                    <th class="p-3">Overall</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $s)
                @php
                $current = $marks[$s->id]->status ?? 'present';
                $p = (int) ($summary['present'][$s->id] ?? 0);
                @endphp
                <tr class="border-t border-gray-100">
                    <td class="p-3 font-semibold">{{ $s->name }}<br><span class="text-xs font-normal text-muted">{{ $s->phone }}</span></td>
                    @foreach(['present', 'absent', 'leave'] as $st)
                    <td class="p-3"><input type="radio" name="status[{{ $s->id }}]" value="{{ $st }}" @checked($current===$st)></td>
                    @endforeach
                    <td class="p-3 text-muted">{{ $p }} / {{ $summary['held'] }}@if($summary['held']) ({{ round($p / $summary['held'] * 100) }}%)@endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <button class="btn btn-primary mt-4">Save attendance</button>
</form>
@endif
@endif
@endsection