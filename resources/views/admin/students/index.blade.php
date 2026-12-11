@extends('layouts.admin')

@section('title', 'Students')
@section('heading', 'Students')

@section('content')
<p class="text-sm text-muted">Students register themselves on the website. A deactivated student cannot log in. Their records are never deleted.</p>

<form method="GET" action="{{ route('admin.students.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Name, email or phone" class="field-input">
    </div>
    <div>
        <label for="status" class="field-label">Status</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="active" @selected($status==='active' )>Active</option>
            <option value="inactive" @selected($status==='inactive' )>Deactivated</option>
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.students.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">{{ number_format($students->total()) }} of {{ number_format($total) }} students</div>

    @if($students->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $total === 0 ? 'No students have registered yet.' : 'No students match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Student</th>
                    <th class="px-6 py-3 font-semibold">Phone</th>
                    <th class="px-6 py-3 font-semibold">Programs</th>
                    <th class="px-6 py-3 font-semibold">Registered</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($students as $student)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <p class="font-semibold text-brand-deep">{{ $student->name }}</p>
                        <p class="text-xs text-muted">{{ $student->email }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $student->phone ?: '—' }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $student->enrollments_count }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $student->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $student->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $student->is_active ? 'Active' : 'Deactivated' }}</span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        <a href="{{ route('admin.enrollments.index', ['q' => $student->email]) }}" class="mr-3 text-sm font-semibold text-muted hover:text-brand">Enrolments</a>
                        <form method="POST" action="{{ route('admin.students.toggle', $student) }}" class="inline"
                            onsubmit="return confirm('{{ $student->is_active ? 'Deactivate' : 'Activate' }} this student?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm font-semibold {{ $student->is_active ? 'text-red-600' : 'text-emerald-700' }} hover:underline">{{ $student->is_active ? 'Deactivate' : 'Activate' }}</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $students->links() }}</div>
    @endif
</div>
@endsection