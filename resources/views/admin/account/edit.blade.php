@extends('layouts.admin')

@section('title', 'My Account')
@section('heading', 'My Account')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mt-1"><x-admin.errors /></div>

    <form method="POST" action="{{ route('admin.account.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold">Your details</h2>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="field-label">Name *</label>
                    <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $user->name) }}" class="field-input">
                </div>
                <div>
                    <label for="phone" class="field-label">Phone</label>
                    <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $user->phone) }}" class="field-input">
                </div>
                <div>
                    <p class="field-label">Email</p>
                    <p class="rounded-xl border border-slate-200 bg-surface px-4 py-3 text-sm text-ink">{{ $user->email }}</p>
                    <p class="mt-1.5 text-xs text-muted">Only a Super Admin can change this.</p>
                </div>
                <div>
                    <p class="field-label">Role</p>
                    <p class="rounded-xl border border-slate-200 bg-surface px-4 py-3 text-sm text-ink">{{ \App\Support\AdminAccess::roleLabel($user->role) }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold">Change password (optional)</h2>
            <p class="mt-1 text-sm text-muted">At least 12 characters, with letters and numbers. Other devices are signed out when you change it.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="current_password" class="field-label">Current password</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="field-input">
                </div>
                <div>
                    <label for="password" class="field-label">New password</label>
                    <input id="password" name="password" type="password" minlength="12" autocomplete="new-password" class="field-input">
                </div>
                <div>
                    <label for="password_confirmation" class="field-label">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" class="field-input">
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
        </div>
    </form>
</div>
@endsection