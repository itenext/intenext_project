@extends('layouts.admin')

@section('title', 'Team')
@section('heading', 'Team')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">Shown on the Team page and the About page.</p>
    <a href="{{ route('admin.team.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add Team Member
    </a>
</div>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    @if($members->isEmpty())
    <p class="p-6 text-sm text-muted">No team members yet.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[40rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Member</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($members as $member)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                            @else
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-brand text-sm font-bold text-white">{{ mb_substr($member->name, 0, 1) }}</span>
                            @endif
                            <div>
                                <a href="{{ route('admin.team.edit', $member) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $member->name }}</a>
                                <p class="text-xs text-muted">{{ $member->designation ?: '—' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        @if($member->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $member->sort_order }}</td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('admin.team.edit', $member) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection