@extends('layouts.admin')

@php
$editing = $course->exists;
$isCert = $type === 'certification';
$label = $isCert ? 'certification program' : 'training course';
@endphp

@section('title', $editing ? 'Edit ' . $course->title : 'Add ' . ucfirst($label))
@section('heading', $editing ? 'Edit Course' : 'Add ' . ucfirst($label))

@section('content')
<a href="{{ route('admin.courses.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to courses
</a>

@if($editing)
<p class="mt-4 rounded-xl border p-3 text-sm font-medium {{ $course->is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($course->is_active)
    Published on the website:
    <a href="{{ $course->url() }}" target="_blank" rel="noopener" class="underline">/courses/{{ $type }}/{{ $course->slug }}</a>
    @unless($course->has_content)
    <br>It is kept out of Google until you add an overview, learning points or a syllabus.
    @endunless
    @else
    This course is unpublished and not visible on the website.
    @endif
</p>
@endif

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" enctype="multipart/form-data" class="space-y-6"
    action="{{ $editing ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
    @csrf
    @if($editing) @method('PUT') @else <input type="hidden" name="type" value="{{ $type }}"> @endif

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">{{ $isCert ? 'Certification program' : 'Training course' }}</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="title" class="field-label">Title *</label>
                <input id="title" name="title" type="text" required maxlength="150" value="{{ old('title', $course->title) }}" class="field-input">
            </div>

            <div>
                <label for="slug" class="field-label">URL name</label>
                <input id="slug" name="slug" type="text" maxlength="170" value="{{ old('slug', $editing ? $course->slug : '') }}"
                    placeholder="{{ $editing ? '' : 'Created from the title if left empty' }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">
                    Public address: <code>/courses/{{ $type }}/&lt;url-name&gt;</code>.
                    {{ $editing ? 'Changing it changes the web address.' : '' }}
                </p>
            </div>

            <div>
                <label for="icon" class="field-label">Icon</label>
                <select id="icon" name="icon" class="field-input">
                    <option value="">Default</option>
                    @foreach($icons as $value => $text)
                    <option value="{{ $value }}" @selected(old('icon', $course->icon) === $value)>{{ $text }} ({{ $value }})</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-muted">Shown when there is no thumbnail.</p>
            </div>

            <div>
                <label for="duration" class="field-label">Duration</label>
                <input id="duration" name="duration" type="text" maxlength="60" value="{{ old('duration', $course->duration) }}"
                    placeholder="{{ $isCert ? 'For example: 4 weeks' : 'For example: 3 months' }}" class="field-input">
            </div>

            <div class="sm:col-span-2">
                <label for="short_description" class="field-label">Short description</label>
                <textarea id="short_description" name="short_description" rows="2" maxlength="300" class="field-input">{{ old('short_description', $course->short_description) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Shown on cards and under the page title. Up to 300 characters.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="overview" class="field-label">{{ $isCert ? 'Course overview' : 'Course description' }}</label>
                <textarea id="overview" name="overview" rows="8" maxlength="30000" class="field-input font-mono">{{ old('overview', $course->overview) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">
                    Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>. HTML is not allowed.
                </p>
            </div>

            @if($isCert)
            <div class="sm:col-span-2">
                <label for="what_you_learn" class="field-label">What you will learn</label>
                <textarea id="what_you_learn" name="what_you_learn" rows="6" maxlength="4000" class="field-input"
                    placeholder="One point per line">{{ old('what_you_learn', is_array($course->what_you_learn) ? implode("\n", $course->what_you_learn) : '') }}</textarea>
                <p class="mt-1.5 text-xs text-muted">One point per line, up to 20.</p>
            </div>
            @endif

            <div class="sm:col-span-2">
                <label for="syllabus" class="field-label">{{ $isCert ? 'Detailed syllabus' : 'Complete syllabus' }}</label>
                <textarea id="syllabus" name="syllabus" rows="12" maxlength="60000" class="field-input font-mono">{{ old('syllabus', $course->syllabus) }}</textarea>
            </div>

            @if($isCert)
            <div class="sm:col-span-2">
                <label for="skills" class="field-label">Skills you will gain</label>
                <textarea id="skills" name="skills" rows="3" maxlength="1000" class="field-input"
                    placeholder="Python, Problem solving, Automation">{{ old('skills', is_array($course->skills) ? implode(', ', $course->skills) : '') }}</textarea>
                <p class="mt-1.5 text-xs text-muted">One per line or separated by commas, up to 20.</p>
            </div>
            @else
            <div class="sm:col-span-2">
                <label for="projects" class="field-label">Practical projects</label>
                <textarea id="projects" name="projects" rows="5" maxlength="4000" class="field-input"
                    placeholder="One project per line">{{ old('projects', is_array($course->projects) ? implode("\n", $course->projects) : '') }}</textarea>
                <p class="mt-1.5 text-xs text-muted">One project per line, up to 15.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="eligibility" class="field-label">Eligibility</label>
                <textarea id="eligibility" name="eligibility" rows="3" maxlength="1000" class="field-input">{{ old('eligibility', $course->eligibility) }}</textarea>
            </div>
            @endif
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">{{ $isCert ? 'Certification fee' : 'Training fee' }}</h2>

        @if($canPrice)
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="fee" class="field-label">Fee (₹){{ $isCert ? ' *' : '' }}</label>
                <input id="fee" name="fee" type="number" min="0" max="1000000" step="0.01" value="{{ old('fee', $course->fee) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">
                    {{ $isCert ? 'Required to publish. This is the amount charged online.' : 'Leave empty to show "Fees on request".' }}
                </p>
            </div>
            <div>
                <label for="fee_note" class="field-label">Fee note</label>
                <input id="fee_note" name="fee_note" type="text" maxlength="100" value="{{ old('fee_note', $course->fee_note) }}" placeholder="For example: inclusive of taxes" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Only write what is true. Ask your accountant about tax before adding wording about GST.</p>
            </div>
        </div>
        @else
        <p class="mt-3 text-sm text-muted">
            Current fee: <strong class="text-brand-deep">{{ $course->fee_label ?? 'not set' }}</strong>.
            Only an Admin or Super Admin can change fees.
        </p>
        @endif

        @if($isCert)
        <div class="mt-5 max-w-xs">
            <label for="pass_percentage" class="field-label">Pass mark (%) *</label>
            <input id="pass_percentage" name="pass_percentage" type="number" min="30" max="100" required value="{{ old('pass_percentage', $course->pass_percentage) }}" class="field-input">
            <p class="mt-1.5 text-xs text-muted">Students need this score in the assessment to get the certificate. Default is 60.</p>
        </div>
        @endif
    </div>

    <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Thumbnail and publishing</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-admin.image-field name="thumbnail" label="Thumbnail" :current="$course->thumbnail" remove-name="remove_thumbnail"
                    help="JPG, PNG or WebP, up to 5 MB. A wide image (about 16:9) looks best. Without one, a blue card with the icon is shown." />
            </div>

            <div>
                <label for="sort_order" class="field-label">Display order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $course->sort_order) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Lower numbers appear first.</p>
            </div>

            <div class="space-y-3 pt-7">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $course->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Published (show on the website)
                </label>

                <input type="hidden" name="is_featured" value="0">
                <label class="flex items-center gap-3 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $course->is_featured)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Featured
                </label>
            </div>
        </div>
    </div>

    <details class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm" @if($errors->has('meta_title') || $errors->has('meta_description')) open @endif>
        <summary class="cursor-pointer text-lg font-bold">Search engine (SEO)</summary>
        <p class="mt-2 text-sm text-muted">Optional. If left empty, a title and description are created automatically.</p>

        <div class="mt-5 space-y-5">
            <div>
                <label for="meta_title" class="field-label">SEO title</label>
                <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $course->meta_title) }}" class="field-input">
            </div>
            <div>
                <label for="meta_description" class="field-label">SEO description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $course->meta_description) }}</textarea>
            </div>
        </div>
    </details>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create course' }}</button>
        <a href="{{ route('admin.courses.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete course</h2>
    <p class="mt-1 text-sm text-muted">
        The course page is removed. The thumbnail stays in the Media Library. Once students have enrolled, a course cannot be deleted,
        only unpublished. To only hide it now, untick "Published" above.
    </p>
    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="mt-4"
        onsubmit="return confirm('Delete {{ addslashes($course->title) }} permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this course</button>
    </form>
</section>
@endif
@endsection