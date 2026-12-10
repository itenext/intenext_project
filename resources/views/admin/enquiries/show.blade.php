@extends('layouts.admin')

@section('title', 'Enquiry #' . $enquiry->id)
@section('heading', 'Enquiry #' . $enquiry->id)

@section('content')
<a href="{{ route('admin.enquiries.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to enquiries
</a>

@if($errors->any())
<div role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
    <ul class="list-disc pl-5">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<div class="mt-5 grid gap-6 lg:grid-cols-3">

    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold">{{ $enquiry->name }}</h2>
                    @if($enquiry->company)<p class="text-sm text-muted">{{ $enquiry->company }}</p>@endif
                </div>
                <x-admin.status-badge :status="$enquiry->status" />
            </div>

            <dl class="mt-6 grid gap-5 text-sm sm:grid-cols-2">
                <div>
                    <dt class="font-semibold text-muted">Email</dt>
                    <dd class="mt-1"><a href="mailto:{{ $enquiry->email }}" class="break-all text-accent hover:underline">{{ $enquiry->email }}</a></dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Phone</dt>
                    <dd class="mt-1"><a href="tel:{{ preg_replace('/[^\d+]/', '', $enquiry->phone) }}" class="text-accent hover:underline">{{ $enquiry->phone }}</a></dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">District</dt>
                    <dd class="mt-1">{{ $enquiry->district ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Service required</dt>
                    <dd class="mt-1">{{ $enquiry->service?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Budget</dt>
                    <dd class="mt-1">{{ $enquiry->budget ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Form</dt>
                    <dd class="mt-1">{{ $enquiry->source === 'quote' ? 'Get a Quote' : 'Contact' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">Received</dt>
                    <dd class="mt-1">{{ $enquiry->created_at->format('d M Y, h:i A') }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-muted">IP address</dt>
                    <dd class="mt-1">{{ $enquiry->ip_address ?: '—' }}</dd>
                </div>
            </dl>

            <p class="mt-6 text-sm font-semibold text-muted">Message</p>
            <div class="mt-2 whitespace-pre-line rounded-xl bg-surface p-4 text-sm leading-relaxed text-ink">{{ $enquiry->message }}</div>
        </div>

        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold">History</h2>

            @if($enquiry->notes->isEmpty())
            <p class="mt-4 text-sm text-muted">No activity yet.</p>
            @else
            <ol class="mt-5 space-y-5 border-l-2 border-slate-200 pl-5">
                @foreach($enquiry->notes as $note)
                <li class="relative">
                    <span class="absolute -left-[27px] top-1 h-3 w-3 rounded-full border-2 border-white bg-accent"></span>
                    <p class="text-xs font-semibold uppercase tracking-wide text-accent">
                        {{ \App\Models\LeadNote::TYPES[$note->type] ?? ucfirst($note->type) }}
                    </p>
                    <p class="mt-1 whitespace-pre-line text-sm text-ink">{{ $note->note }}</p>
                    <p class="mt-1 text-xs text-muted">
                        {{ $note->created_at->format('d M Y, h:i A') }} &middot; {{ $note->user?->name ?? 'Website' }}
                    </p>
                </li>
                @endforeach
            </ol>
            @endif
        </div>
    </div>

    <aside class="space-y-6">
        <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="space-y-4 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold">Manage lead</h2>

            <div>
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="field-input">
                    @foreach(\App\Models\Enquiry::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $enquiry->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="assigned_to" class="field-label">Assigned to</label>
                <select id="assigned_to" name="assigned_to" class="field-input">
                    <option value="">Unassigned</option>
                    @foreach($assignees as $user)
                    <option value="{{ $user->id }}" @selected((string) old('assigned_to', $enquiry->assigned_to) === (string) $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="follow_up_at" class="field-label">Follow-up date</label>
                <input id="follow_up_at" name="follow_up_at" type="datetime-local"
                    value="{{ old('follow_up_at', $enquiry->follow_up_at?->format('Y-m-d\TH:i')) }}" class="field-input">
            </div>

            <button type="submit" class="btn btn-primary w-full">Save changes</button>
        </form>

        <form method="POST" action="{{ route('admin.enquiries.notes.store', $enquiry) }}" class="space-y-4 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            <h2 class="text-lg font-bold">Add a note</h2>

            <div>
                <label for="type" class="field-label">Type</label>
                <select id="type" name="type" class="field-input">
                    @foreach($noteTypes as $key => $label)
                    <option value="{{ $key }}" @selected(old('type')===$key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="note" class="field-label">Note</label>
                <textarea id="note" name="note" rows="4" maxlength="2000" required class="field-input">{{ old('note') }}</textarea>
            </div>

            <button type="submit" class="btn btn-outline w-full">Add note</button>
        </form>

        @if(in_array(auth()->user()->role, ['super_admin', 'admin'], true))
        <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}"
            onsubmit="return confirm('Delete this enquiry? It will be removed from the list.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full rounded-full border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">
                Delete enquiry
            </button>
        </form>
        @endif
    </aside>
</div>
@endsection