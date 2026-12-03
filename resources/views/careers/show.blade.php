@extends('layouts.app')

@section('title', $career->title . ' | Careers | Intenext Solutions')
@section('meta_description', 'Apply for ' . $career->title . ' at Intenext Solutions, Patna, Bihar.')

@php
$md = fn ($t) => \Illuminate\Support\Str::markdown($t, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
@endphp

@section('content')
<x-site.page-header :title="$career->title"
    :subtitle="collect([$career->department, $career->location, $career->employment_type, $career->experience])->filter()->implode(' · ')"
    :breadcrumbs="[['Home', '/'], ['Careers', '/careers'], [$career->title, null]]" />

<section class="section">
    <div class="container-x grid gap-12 lg:grid-cols-5">

        <div class="space-y-10 lg:col-span-3">
            <div>
                <h2 class="text-2xl font-bold">About the role</h2>
                <div class="prose-content mt-4">{!! $md($career->description) !!}</div>
            </div>

            @if($career->requirements)
            <div>
                <h2 class="text-2xl font-bold">Requirements</h2>
                <div class="prose-content mt-4">{!! $md($career->requirements) !!}</div>
            </div>
            @endif

            @if($career->closing_date)
            <p class="text-sm font-medium text-muted">Last date to apply: {{ $career->closing_date->format('d M Y') }}</p>
            @endif
        </div>

        <div class="lg:col-span-2">
            <div id="apply" class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm lg:sticky lg:top-28">
                <h2 class="text-xl font-bold">Apply for this role</h2>

                <form method="POST" action="{{ route('careers.apply', $career->slug) }}" enctype="multipart/form-data" class="relative mt-5 space-y-4">
                    @csrf

                    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                        <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    @if(session('success'))
                    <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">Please correct the highlighted fields and try again.</div>
                    @endif

                    <div>
                        <label for="name" class="field-label">Full Name *</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="field-input">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="field-label">Email *</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" class="field-input">
                        @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="field-label">Phone Number *</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel" class="field-input">
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="cover_letter" class="field-label">Cover Letter (optional)</label>
                        <textarea id="cover_letter" name="cover_letter" rows="4" maxlength="3000" class="field-input">{{ old('cover_letter') }}</textarea>
                        @error('cover_letter')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="resume" class="field-label">Resume * <span class="font-normal text-muted">(PDF, DOC or DOCX, max 2 MB)</span></label>
                        <input id="resume" name="resume" type="file" required accept=".pdf,.doc,.docx" class="field-input !py-2.5">
                        @error('resume')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-full">Submit Application</button>
                    <p class="text-xs text-muted">
                        Your details are used only to process your application. See our
                        <a href="/privacy-policy" class="font-medium text-accent underline">Privacy Policy</a>.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection