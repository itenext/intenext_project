@extends('layouts.admin')

@php
$editing = $user->exists;
$isSelf = $editing && $user->id === auth()->id();
$lastLogin = $editing && $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at) : null;
@endphp

@section('title', $editing ? 'Edit ' . $user->name : 'Add User')
@section('heading', $editing ? 'Edit User' : 'Add User')

@section('content')
<a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to users
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $user->is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($user->is_active)
    This user is active. Last login: {{ $lastLogin ? $lastLogin->format('d M Y, h:i A') : 'never' }}.
    @else
    This user is deactivated and cannot sign in.
    @endif
</p>
@endif

@if($isSelf)
<p class="mt-4 rounded-xl border border-slate-200 bg-white p-3 text-sm text-ink/85">
    This is your own account. You cannot change your own role or deactivate yourself here.
    To change your password, use <a href="{{ route('admin.account.edit') }}" class="font-semibold text-accent underline">My Account</a>.
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" class="space-y-6" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">User details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Name *</label>
                <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $user->name) }}" autocomplete="off" class="field-input">
            </div>

            <div>
                <label for="email" class="field-label">Email (used to sign in) *</label>
                <input id="email" name="email" type="email" required maxlength="190" value="{{ old('email', $user->email) }}" autocomplete="off" class="field-input">
            </div>

            <div>
                <label for="phone" class="field-label">Phone</label>
                <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $user->phone) }}" autocomplete="off" class="field-input">
            </div>

            <div>
                <label for="role" class="field-label">Role *</label>
                @if($isSelf)
                <input type="hidden" name="role" value="{{ $user->role }}">
                <p class="rounded-xl border border-slate-200 bg-surface px-4 py-3 text-sm text-ink">{{ \App\Support\AdminAccess::roleLabel($user->role) }}</p>
                @else
                <select id="role" name="role" required class="field-input">
                    @foreach($roles as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @endif
                <ul class="mt-2 space-y-1 text-xs text-muted">
                    <li><strong>Super Admin:</strong> everything, including users, settings and logs.</li>
                    <li><strong>Admin:</strong> all content and leads, but not users, settings or logs.</li>
                    <li><strong>Editor:</strong> website content only (blog, portfolio, pages, media...).</li>
                    <li><strong>Sales:</strong> enquiries and the lead pipeline only.</li>
                </ul>
            </div>

            <div class="sm:col-span-2">
                @if($isSelf)
                <input type="hidden" name="is_active" value="1">
                @else
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $user->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Active (can sign in)
                </label>
                <p class="mt-1.5 text-xs text-muted">Unticking this signs the person out immediately and blocks sign-in. Their past work stays on the website.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">{{ $editing ? 'Set a new password (optional)' : 'Password' }}</h2>
        <p class="mt-1 text-sm text-muted">
            At least 12 characters, with letters and numbers.
            @if($editing)
            Leave both boxes empty to keep the current password. Setting a new one signs the person out of all devices.
            @else
            Share it with the person safely (not in a public chat), and ask them to change it from "My Account".
            @endif
        </p>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="field-label">{{ $editing ? 'New password' : 'Password *' }}</label>
                <input id="password" name="password" type="password" minlength="12" {{ $editing ? '' : 'required' }} autocomplete="new-password" class="field-input">
            </div>
            <div>
                <label for="password_confirmation" class="field-label">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" class="field-input">
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create user' }}</button>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>
@endsection