@extends('layouts.admin')

@section('title', 'Application #' . $application->id)
@section('heading', 'Application #' . $application->id)

@php
$badge = [
'new' => 'bg-blue-100 text-blue-700',
'reviewed' => 'bg-amber-100 text-amber-700',
'shortlisted' => 'bg-indigo-100 text-indigo-700',
'rejected' => 'bg-slate-200 text-slate-700',
'hired' => 'bg-emerald-100 text-emerald-700',
];
@endphp

@section('content')
<a href="{{ route('admin.applications.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to applications
</a>

<div class="mt-5"><x-admin.errors /></div>

<div class="grid gap-6 lg:grid-cols-3">

    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold">{{ $application->name }}</h2>
                    <p class="text-sm text-muted">Applied for: {{ $application->career?->title ?? 'Job removed' }}</p>
                </div>
                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$application->status] ?? 'bg-slate-100 text-slate-700' }}">
                    {{ \App\Models\JobApplication::STATUSES[$application->status] ?? $application->status }}
                </span>
            </div>

            <dl class="mt-6 grid gap-5 text-sm sm:grid-cols-2">
                <div>
                    <dt class="font-semibold text-muted">Email</dt>
                    <dd class="mt-1"><a href="mailto:{{ $application->email }}" class="break-all text-accent hover:underline">{{ $application->email }}</a></dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Phone</dt>
                    <dd class="mt-1"><a href="tel:{{ preg_replace('/[^\d+]/', '', $application->phone) }}" class="text-accent hover:underline">{{ $application->phone }}</a></dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Applied on</dt>
                    <dd class="mt-1">{{ $application->created_at->format('d M Y, h:i A') }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Resume</dt>
                    <dd class="mt-1">
                        @if($hasResume)
                        <a href="{{ route('admin.applications.resume', $application) }}" class="inline-flex items-center gap-2 font-semibold text-accent hover:underline">
                            <i data-lucide="download" class="h-4 w-4"></i> Download resume
                        </a>
                        @else
                        <span class="text-muted">No resume file available</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <p class="mt-6 text-sm font-semibold text-muted">Cover letter</p>
            @if($application->cover_letter)
            <div class="mt-2 whitespace-pre-line rounded-xl bg-surface p-4 text-sm leading-relaxed text-ink">{{ $application->cover_letter }}</div>
            @else
            <p class="mt-2 text-sm text-muted">No cover letter was written.</p>
            @endif
        </div>
    </div>

    <aside class="space-y-6">
        <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="space-y-4 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold">Manage application</h2>

            <div>
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="field-input">
                    @foreach(\App\Models\JobApplication::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $application->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="admin_note" class="field-label">Internal note</label>
                <textarea id="admin_note" name="admin_note" rows="6" maxlength="3000" class="field-input">{{ old('admin_note', $application->admin_note) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Only your team sees this. The applicant never does.</p>
            </div>

            <button type="submit" class="btn btn-primary w-full">Save changes</button>
        </form>

        @if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
        <form method="POST" action="{{ route('admin.applications.destroy', $application) }}"
            onsubmit="return confirm('Delete this application? It will be removed from the list.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full rounded-full border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">
                Delete application
            </button>
        </form>
        @endif
    </aside>
</div>
@endsection