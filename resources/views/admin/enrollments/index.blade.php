@extends('layouts.admin')

@section('title', 'Student Enrolments')
@section('heading', 'Student Enrolments')

@section('content')
<p class="text-sm text-muted">
    A student studies a program only while their enrolment is <strong>Active</strong>. Online payment will create enrolments automatically later.
    Until then, give access by hand below.
</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.enrollments.store') }}" class="mt-3 grid gap-4 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:grid-cols-12">
    @csrf
    <h2 class="text-base font-bold sm:col-span-12">Give a student access</h2>
    <div class="sm:col-span-4">
        <label for="student_email" class="field-label">Student's email *</label>
        <input id="student_email" name="student_email" type="email" required value="{{ old('student_email') }}" class="field-input">
        <p class="mt-1.5 text-xs text-muted">The student must have registered first.</p>
    </div>
    <div class="sm:col-span-4">
        <label for="course_id" class="field-label">Program *</label>
        <select id="course_id" name="course_id" required class="field-input">
            <option value="">Choose a program</option>
            @foreach($courses as $item)
            <option value="{{ $item->id }}" @selected((string) old('course_id')===(string) $item->id)>{{ $item->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="sm:col-span-2">
        <label for="access_expires_at" class="field-label">Access until</label>
        <input id="access_expires_at" name="access_expires_at" type="date" value="{{ old('access_expires_at') }}" class="field-input">
        <p class="mt-1.5 text-xs text-muted">Empty means forever.</p>
    </div>
    <div class="flex items-end sm:col-span-2">
        <button type="submit" class="btn btn-primary w-full !py-3">Give access</button>
    </div>
</form>

<form method="GET" action="{{ route('admin.enrollments.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-5">
    <div class="sm:col-span-2">
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Student name or email" class="field-input">
    </div>
    <div>
        <label for="course" class="field-label">Program</label>
        <select id="course" name="course" class="field-input">
            <option value="">All</option>
            @foreach($courses as $item)<option value="{{ $item->id }}" @selected($course===(string) $item->id)>{{ $item->title }}</option>@endforeach
        </select>
    </div>
    <div>
        <label for="status" class="field-label">Status</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            @foreach(\App\Models\Enrollment::STATUSES as $key => $label)<option value="{{ $key }}" @selected($status===$key)>{{ $label }}</option>@endforeach
        </select>
    </div>
    <div>
        <label for="passed" class="field-label">Assessment</label>
        <select id="passed" name="passed" class="field-input">
            <option value="">All</option>
            <option value="yes" @selected($passed==='yes' )>Passed</option>
            <option value="no" @selected($passed==='no' )>Not passed</option>
        </select>
    </div>
    <div class="flex items-end gap-3 sm:col-span-5">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.enrollments.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">{{ number_format($enrollments->total()) }} of {{ number_format($total) }} enrolments</div>

    @if($enrollments->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $total === 0 ? 'No enrolments yet.' : 'No enrolments match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[60rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Student</th>
                    <th class="px-6 py-3 font-semibold">Program</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Assessment</th>
                    <th class="px-6 py-3 font-semibold">Since</th>
                    <th class="px-6 py-3 font-semibold">Manage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 align-top">
                @foreach($enrollments as $row)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <p class="font-semibold text-brand-deep">{{ $row->student?->name }}</p>
                        <p class="text-xs text-muted">{{ $row->student?->email }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/85">{{ $row->course?->title }}</td>
                    <td class="px-6 py-3">
                        @if($row->isUsable())
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Active</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $row->status === 'active' ? 'Ended' : \App\Models\Enrollment::STATUSES[$row->status] ?? $row->status }}</span>
                        @endif
                        <p class="mt-1 text-xs text-muted">{{ $row->source === 'manual' ? 'Given by ' . ($row->grantedBy?->name ?? 'admin') : 'Paid' }}</p>
                    </td>
                    <td class="px-6 py-3">
                        @if($row->passed_at)
                        <span class="font-semibold text-emerald-700">Passed · {{ $row->best_score }}%</span>
                        @elseif($row->best_score !== null)
                        <span class="text-ink/80">Best {{ $row->best_score }}%</span>
                        @else
                        <span class="text-muted">Not attempted</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $row->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-3">
                        <form method="POST" action="{{ route('admin.enrollments.update', $row) }}" class="flex flex-wrap items-end gap-2">
                            @csrf
                            @method('PUT')
                            <select name="status" aria-label="Status" class="field-input !w-32 !py-2 !text-xs">
                                @foreach(\App\Models\Enrollment::STATUSES as $key => $label)<option value="{{ $key }}" @selected($row->status === $key)>{{ $label }}</option>@endforeach
                            </select>
                            <input type="date" name="access_expires_at" aria-label="Access until" value="{{ $row->access_expires_at?->format('Y-m-d') }}" class="field-input !w-36 !py-2 !text-xs">
                            <button type="submit" class="rounded-full border border-brand px-3 py-1.5 text-xs font-semibold text-brand transition hover:bg-brand hover:text-white">Save</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $enrollments->links() }}</div>
    @endif
</div>
@endsection