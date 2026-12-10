@extends('layouts.admin')

@section('title', 'Admin Users')
@section('heading', 'Admin Users')

@php
$roleBadge = [
'super_admin' => 'bg-purple-100 text-purple-700',
'admin' => 'bg-indigo-100 text-indigo-700',
'editor' => 'bg-blue-100 text-blue-700',
'sales' => 'bg-amber-100 text-amber-700',
];
@endphp

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">Users are never deleted. To remove someone's access, deactivate them.</p>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add User
    </a>
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Name or email" class="field-input">
    </div>
    <div>
        <label for="role" class="field-label">Role</label>
        <select id="role" name="role" class="field-input">
            <option value="">All roles</option>
            @foreach($roles as $value => $label)
            <option value="{{ $value }}" @selected($role===$value)>{{ $label }}</option>
            @endforeach
        </select>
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
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($users->total()) }} of {{ number_format($total) }} {{ $total === 1 ? 'user' : 'users' }}
    </div>

    @if($users->isEmpty())
    <p class="p-6 text-sm text-muted">No users match these filters.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">User</th>
                    <th class="px-6 py-3 font-semibold">Role</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Last login</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $item)
                @php
                $lastLogin = $item->last_login_at ? \Illuminate\Support\Carbon::parse($item->last_login_at) : null;
                @endphp
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.users.edit', $item) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $item->name }}</a>
                        @if($item->id === auth()->id())<span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">You</span>@endif
                        <p class="text-xs text-muted">{{ $item->email }}</p>
                    </td>
                    <td class="px-6 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $roleBadge[$item->role] ?? 'bg-slate-100 text-slate-700' }}">{{ \App\Support\AdminAccess::roleLabel($item->role) }}</span>
                    </td>
                    <td class="px-6 py-3">
                        @if($item->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Active</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Deactivated</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ $lastLogin ? $lastLogin->format('d M Y, h:i A') : 'Never' }}</td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('admin.users.edit', $item) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $users->links() }}</div>
    @endif
</div>

<details class="mt-6 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
    <summary class="cursor-pointer text-lg font-bold">What each role can open</summary>

    <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[36rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-2 font-semibold">Module</th>
                    @foreach($roles as $label)<th class="px-4 py-2 text-center font-semibold">{{ $label }}</th>@endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($matrix as $row)
                <tr>
                    <td class="px-4 py-2 font-medium text-brand-deep">{{ $row['label'] }}</td>
                    @foreach(array_keys($roles) as $r)
                    <td class="px-4 py-2 text-center">
                        @if($row['access'][$r])<span class="font-bold text-emerald-600">Yes</span>@else<span class="text-slate-300">No</span>@endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <ul class="mt-4 list-disc space-y-1 pl-5 text-xs text-muted">
        <li>Everyone can open the Dashboard and their own "My Account" page.</li>
        <li>Only Super Admins and Admins can delete things.</li>
        <li>Enquiries can be assigned to Super Admins, Admins and Sales users.</li>
    </ul>
</details>
@endsection