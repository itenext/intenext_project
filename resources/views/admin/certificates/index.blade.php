@extends('layouts.admin')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-brand">Certificates</h1>
</div>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input type="text" name="q" value="{{ $q }}" placeholder="Search ID, name, course or email"
        class="w-full rounded-lg border border-gray-300 px-3 py-2 sm:w-72">
    <select name="status" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">All statuses</option>
        <option value="valid" @selected($status==='valid' )>Valid</option>
        <option value="revoked" @selected($status==='revoked' )>Revoked</option>
    </select>
    <button class="btn btn-primary">Filter</button>
</form>

@if(session('success'))
<div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>
@endif

<div class="mt-6 overflow-x-auto rounded-xl border border-gray-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left text-muted">
            <tr>
                <th class="p-3">Certificate ID</th>
                <th class="p-3">Student</th>
                <th class="p-3">Program</th>
                <th class="p-3">Issued</th>
                <th class="p-3">Status</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($certificates as $c)
            <tr class="border-t border-gray-100 align-top">
                <td class="p-3 font-mono">{{ $c->certificate_no }}</td>
                <td class="p-3">{{ $c->student_name }}<br><span class="text-xs text-muted">{{ $c->student?->email }}</span></td>
                <td class="p-3">{{ $c->course_title }}</td>
                <td class="p-3">{{ $c->issued_on->format('d M Y') }}</td>
                <td class="p-3">
                    @if($c->isValid()) <span class="font-semibold text-green-700">Valid</span>
                    @else <span class="font-semibold text-amber-700">Revoked</span><br><span class="text-xs text-muted">{{ $c->revoked_reason }}</span>
                    @endif
                </td>
                <td class="space-y-2 p-3">
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.certificates.download', $c) }}" class="font-semibold text-brand">PDF</a>
                        <a href="{{ route('certificates.verify', $c->certificate_no) }}" target="_blank" rel="noopener" class="font-semibold text-brand">Public page</a>
                        <form method="POST" action="{{ route('admin.certificates.refresh', $c) }}">@csrf @method('PUT')
                            <button class="font-semibold text-brand" title="Re-read student name and course title">Update name</button>
                        </form>
                    </div>
                    @if($c->isValid())
                    <form method="POST" action="{{ route('admin.certificates.revoke', $c) }}" class="flex gap-2">
                        @csrf @method('PUT')
                        <input type="text" name="reason" required maxlength="255" placeholder="Reason to revoke"
                            class="w-40 rounded border border-gray-300 px-2 py-1 text-xs">
                        <button class="text-xs font-semibold text-red-600" onclick="return confirm('Revoke this certificate?')">Revoke</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('admin.certificates.restore', $c) }}">@csrf @method('PUT')
                        <button class="text-xs font-semibold text-green-700">Restore</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-muted">No certificates found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $certificates->links() }}</div>
@endsection