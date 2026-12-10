@extends('layouts.admin')

@section('title', 'About')
@section('heading', 'About')

@section('content')
<p class="text-sm text-muted">
    Text for the About page (and the About section on the homepage). Leave a box empty to use the standard text.
    Team members are managed under Team.
</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.about.update') }}" class="space-y-6">
    @csrf
    @method('PUT')

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Who we are</h2>
        <div class="mt-5">
            <label for="about_text" class="field-label">Company introduction</label>
            <textarea id="about_text" name="about_text" rows="6" maxlength="1500" class="field-input">{{ old('about_text', $v['about_text']) }}</textarea>
            <p class="mt-1.5 text-xs text-muted">Plain text, up to 1500 characters.</p>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Mission and approach</h2>
        <div class="mt-5 space-y-5">
            <div>
                <label for="about_mission" class="field-label">Our Mission</label>
                <textarea id="about_mission" name="about_mission" rows="3" maxlength="600" class="field-input">{{ old('about_mission', $v['about_mission']) }}</textarea>
            </div>
            <div>
                <label for="about_aim" class="field-label">Our Aim</label>
                <textarea id="about_aim" name="about_aim" rows="3" maxlength="600" class="field-input">{{ old('about_aim', $v['about_aim']) }}</textarea>
            </div>
            <div>
                <label for="about_serves" class="field-label">Who We Serve</label>
                <textarea id="about_serves" name="about_serves" rows="2" maxlength="400" class="field-input">{{ old('about_serves', $v['about_serves']) }}</textarea>
            </div>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">Save About content</button>
        <a href="{{ route('about') }}" target="_blank" rel="noopener" class="text-sm font-semibold text-muted hover:text-brand">View About page</a>
    </div>
</form>
@endsection