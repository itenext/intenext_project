@extends('layouts.app')

@section('title', 'Apply for ' . $course->title . ' | Intenext Solutions')

@push('head')
<meta name="robots" content="noindex,follow">
@endpush

@section('content')
<x-site.page-header :title="'Apply: ' . $course->title" subtitle="Submit your details. Our team will contact you to confirm your batch."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Professional Training', '/courses/training'], [$course->title, route('courses.training.show', $course->slug)], ['Apply', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-2xl">
            @if(session('success'))
            <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-800">
                <p class="font-semibold">{{ session('success') }}</p>
                <a href="/courses/training" class="btn btn-outline mt-4">Browse more courses</a>
            </div>
            @else
            <form method="POST" action="{{ route('courses.training.apply.submit', $course->slug) }}" class="card space-y-5 !p-6">
                @csrf

                <div class="hidden" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="text-sm font-semibold">Full name *</label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="120"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="text-sm font-semibold">Mobile number *</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" required maxlength="20" inputmode="tel"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="text-sm font-semibold">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="city" class="text-sm font-semibold">City</label>
                        <input id="city" name="city" value="{{ old('city') }}" maxlength="100"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                    </div>
                    <div>
                        <label for="qualification" class="text-sm font-semibold">Qualification</label>
                        <input id="qualification" name="qualification" value="{{ old('qualification') }}" maxlength="150"
                            placeholder="e.g. B.Tech, 12th, BCA"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                    </div>
                </div>

                @if($batches->isNotEmpty())
                <div>
                    <label for="batch_id" class="text-sm font-semibold">Preferred batch</label>
                    <select id="batch_id" name="batch_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        <option value="">No preference</option>
                        @foreach($batches as $b)
                        <option value="{{ $b->id }}" @selected(old('batch_id')==$b->id)>
                            {{ $b->name }}@if($b->start_date) &middot; starts {{ $b->start_date->format('d M Y') }}@endif @if($b->timing) &middot; {{ $b->timing }}@endif
                        </option>
                        @endforeach
                    </select>
                    @error('batch_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                @endif

                <div>
                    <label for="message" class="text-sm font-semibold">Message (optional)</label>
                    <textarea id="message" name="message" rows="4" maxlength="1500"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full">Submit Application</button>
                <p class="text-center text-xs text-muted">No online payment is needed. Our team will contact you to confirm admission.</p>
            </form>
            @endif
        </div>
    </div>
</section>
@endsection