@extends('layouts.admin')

@section('title', 'Course Pricing')
@section('heading', 'Course Pricing')

@section('content')
<p class="text-sm text-muted">
    Change all course and workshop prices in one place. Every change is recorded in the Activity Log with the old and new price.
    Online payments (added later) use the fee at the time of purchase.
</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.pricing.update') }}" class="space-y-8">
    @csrf
    @method('PUT')

    <section class="rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="border-b border-slate-200/70 p-5">
            <h2 class="text-lg font-bold">Certification programs (online)</h2>
            <p class="mt-1 text-sm text-muted">A published program must have a fee above zero.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Program</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Fee (₹)</th>
                        <th class="px-5 py-3 font-semibold">Fee note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($certification as $course)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-brand-deep">{{ $course->title }}</td>
                        <td class="px-5 py-3 text-xs font-semibold {{ $course->is_active ? 'text-emerald-700' : 'text-slate-500' }}">{{ $course->is_active ? 'Published' : 'Unpublished' }}</td>
                        <td class="px-5 py-3">
                            <input name="courses[{{ $course->id }}][fee]" type="number" min="0" max="1000000" step="0.01"
                                value="{{ old("courses.{$course->id}.fee", $course->fee) }}" aria-label="Fee for {{ $course->title }}" class="field-input !w-36 !py-2">
                        </td>
                        <td class="px-5 py-3">
                            <input name="courses[{{ $course->id }}][fee_note]" type="text" maxlength="100"
                                value="{{ old("courses.{$course->id}.fee_note", $course->fee_note) }}" aria-label="Fee note for {{ $course->title }}" class="field-input !py-2">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-4 text-muted">No certification programs yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="border-b border-slate-200/70 p-5">
            <h2 class="text-lg font-bold">Professional training courses (classroom)</h2>
            <p class="mt-1 text-sm text-muted">Leave a fee empty to show "Fees on request".</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Course</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Fee (₹)</th>
                        <th class="px-5 py-3 font-semibold">Fee note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($training as $course)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-brand-deep">{{ $course->title }}</td>
                        <td class="px-5 py-3 text-xs font-semibold {{ $course->is_active ? 'text-emerald-700' : 'text-slate-500' }}">{{ $course->is_active ? 'Published' : 'Unpublished' }}</td>
                        <td class="px-5 py-3">
                            <input name="courses[{{ $course->id }}][fee]" type="number" min="0" max="1000000" step="0.01"
                                value="{{ old("courses.{$course->id}.fee", $course->fee) }}" aria-label="Fee for {{ $course->title }}" class="field-input !w-36 !py-2">
                        </td>
                        <td class="px-5 py-3">
                            <input name="courses[{{ $course->id }}][fee_note]" type="text" maxlength="100"
                                value="{{ old("courses.{$course->id}.fee_note", $course->fee_note) }}" aria-label="Fee note for {{ $course->title }}" class="field-input !py-2">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-4 text-muted">No training courses yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        <div class="border-b border-slate-200/70 p-5">
            <h2 class="text-lg font-bold">College workshop packages</h2>
            <p class="mt-1 text-sm text-muted">These are starting fees. Workshops are arranged by quotation, with no online payment.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[36rem] text-left text-sm">
                <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Package</th>
                        <th class="px-5 py-3 font-semibold">Duration</th>
                        <th class="px-5 py-3 font-semibold">Starting fee (₹)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($packages as $package)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-brand-deep">{{ $package->name }}</td>
                        <td class="px-5 py-3 text-ink/80">{{ $package->duration_label }}</td>
                        <td class="px-5 py-3">
                            <input name="packages[{{ $package->id }}][fee]" type="number" min="0" max="1000000" step="0.01"
                                value="{{ old("packages.{$package->id}.fee", $package->starting_fee) }}" aria-label="Starting fee for {{ $package->name }}" class="field-input !w-36 !py-2">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-4 text-muted">No workshop packages yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">Save prices</button>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>
@endsection