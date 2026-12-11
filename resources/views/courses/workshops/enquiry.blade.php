@extends('layouts.app')

@section('title', 'Request a College Workshop | Intenext Solutions')

@push('head')
<meta name="robots" content="noindex,follow">
@endpush

@section('content')
<x-site.page-header title="Request a Workshop" subtitle="Tell us about your college and the workshop you need. We will reply with a quotation."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['College Workshops', '/courses/workshops'], ['Enquiry', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-3xl">
            @if(session('success'))
            <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-800">
                <p class="font-semibold">{{ session('success') }}</p>
                <a href="/courses/workshops" class="btn btn-outline mt-4">Back to workshops</a>
            </div>
            @else
            <form method="POST" action="{{ route('courses.workshops.enquiry.submit') }}" class="card space-y-5 !p-6">
                @csrf

                <div class="hidden" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="college_name" class="text-sm font-semibold">College / Institution name *</label>
                        <input id="college_name" name="college_name" value="{{ old('college_name') }}" required maxlength="200"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('college_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="institution_type" class="text-sm font-semibold">Type *</label>
                        <select id="institution_type" name="institution_type" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                            <option value="">Select</option>
                            <option value="government" @selected(old('institution_type')==='government' )>Government</option>
                            <option value="private" @selected(old('institution_type')==='private' )>Private</option>
                        </select>
                        @error('institution_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="text-sm font-semibold">College address *</label>
                    <textarea id="address" name="address" rows="2" required maxlength="500"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">{{ old('address') }}</textarea>
                    @error('address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="contact_person" class="text-sm font-semibold">Contact person *</label>
                        <input id="contact_person" name="contact_person" value="{{ old('contact_person') }}" required maxlength="120"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('contact_person')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="designation" class="text-sm font-semibold">Designation</label>
                        <input id="designation" name="designation" value="{{ old('designation') }}" maxlength="120"
                            placeholder="e.g. Training & Placement Officer"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                    </div>
                    <div>
                        <label for="email" class="text-sm font-semibold">Email *</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="text-sm font-semibold">Mobile number *</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" required maxlength="20" inputmode="tel"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="topic_id" class="text-sm font-semibold">Workshop topic *</label>
                        <select id="topic_id" name="topic_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                            <option value="">Select a topic</option>
                            @foreach($topics as $t)
                            <option value="{{ $t->id }}" @selected(old('topic_id')==$t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                        @error('topic_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="package_id" class="text-sm font-semibold">Duration / package</label>
                        <select id="package_id" name="package_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                            <option value="">Not sure yet</option>
                            @foreach($packages as $p)
                            <option value="{{ $p->id }}" @selected(old('package_id')==$p->id)>{{ $p->name }} ({{ $p->duration_label }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="students_count" class="text-sm font-semibold">Number of students</label>
                        <input id="students_count" type="number" min="1" max="10000" name="students_count" value="{{ old('students_count') }}"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('students_count')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="preferred_date" class="text-sm font-semibold">Preferred date</label>
                        <input id="preferred_date" type="date" name="preferred_date" min="{{ now()->toDateString() }}" value="{{ old('preferred_date') }}"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        @error('preferred_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="requirements" class="text-sm font-semibold">Additional requirements</label>
                    <textarea id="requirements" name="requirements" rows="4" maxlength="2000"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5">{{ old('requirements') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full">Submit Enquiry</button>
                <p class="text-center text-xs text-muted">There is no online payment. We will contact you and send a quotation.</p>
            </form>
            @endif
        </div>
    </div>
</section>
@endsection