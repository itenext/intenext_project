@extends('layouts.admin')

@section('title', 'Courses')
@section('heading', 'Courses')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">
        Certification programs are sold online. Training courses are classroom courses people apply for.
        A page stays out of Google until it has real content.
    </p>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.courses.create', ['type' => 'certification']) }}" class="btn btn-primary !py-2.5">
            <i data-lucide="plus" class="h-4 w-4"></i> Add Certification Program
        </a>
        <a href="{{ route('admin.courses.create', ['type' => 'training']) }}" class="btn btn-outline !py-2.5">
            <i data-lucide="plus" class="h-4 w-4"></i> Add Training Course
        </a>
    </div>
</div>

<div class="mt-5 flex flex-wrap gap-2">
    @foreach(['' => ['All', $counts['all']], 'certification' => ['Certification', $counts['certification']], 'training' => ['Training', $counts['training']]] as $key => [$label, $count])
    <a href="{{ $key === '' ? route('admin.courses.index') : route('admin.courses.index', ['type' => $key]) }}"
        class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $type === $key ? 'border-brand bg-brand text-white' : 'border-slate-200 bg-white text-brand hover:border-brand' }}">
        {{ $label }} ({{ number_format($count) }})
    </a>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.courses.index') }}" class="mt-4 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-3">
    <input type="hidden" name="type" value="{{ $type }}">
    <div>
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Course title" class="field-input">
    </div>
    <div>
        <label for="status" class="field-label">Show</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            <option value="live" @selected($status==='live' )>Published</option>
            <option value="hidden" @selected($status==='hidden' )>Unpublished</option>
            <option value="empty" @selected($status==='empty' )>Without content</option>
        </select>
    </div>
    <div class="flex items-end gap-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.courses.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">
        {{ number_format($courses->total()) }} {{ $courses->total() === 1 ? 'course' : 'courses' }}
    </div>

    @if($courses->isEmpty())
    <p class="p-6 text-sm text-muted">{{ $counts['all'] === 0 ? 'No courses yet.' : 'No courses match these filters.' }}</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[56rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Course</th>
                    <th class="px-6 py-3 font-semibold">Type</th>
                    <th class="px-6 py-3 font-semibold">Fee</th>
                    <th class="px-6 py-3 font-semibold">Content</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($courses as $course)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="" class="h-10 w-14 rounded-lg border border-slate-200/70 bg-white object-cover">
                            @else
                            <span class="bg-hero inline-flex h-10 w-14 items-center justify-center rounded-lg text-white/90">
                                <i data-lucide="{{ $course->icon ?: 'graduation-cap' }}" class="h-5 w-5"></i>
                            </span>
                            @endif
                            <div>
                                <a href="{{ route('admin.courses.edit', $course) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $course->title }}</a>
                                <p class="text-xs text-muted">/courses/{{ $course->type }}/{{ $course->slug }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $course->type === 'certification' ? 'Certification' : 'Training' }}</td>
                    <td class="whitespace-nowrap px-6 py-3 font-semibold text-brand-deep">
                        @if($course->fee_label)
                        {{ $course->fee_label }}
                        @elseif($course->type === 'certification')
                        <span class="text-amber-700">No fee set</span>
                        @else
                        <span class="font-normal text-muted">On request</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        @if($course->has_content)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Has content</span>
                        @else
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Needs content</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        @if($course->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Published</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Unpublished</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        @if($course->is_active)
                        <a href="{{ $course->url() }}" target="_blank" rel="noopener" class="mr-3 text-sm font-semibold text-muted hover:text-brand">View</a>
                        @endif
                        <form method="POST" action="{{ route('admin.courses.toggle', $course) }}" class="mr-3 inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm font-semibold {{ $course->is_active ? 'text-amber-700' : 'text-emerald-700' }} hover:underline">
                                {{ $course->is_active ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        @if($course->type === 'certification')
                        <a href="{{ route('admin.materials.show', $course) }}" class="mr-3 text-sm font-semibold text-muted hover:text-brand">Materials</a>
                        <a href="{{ route('admin.quiz.show', $course) }}" class="mr-3 text-sm font-semibold text-muted hover:text-brand">Quiz</a>
                        @endif
                        <a href="{{ route('admin.courses.edit', $course) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $courses->links() }}</div>
    @endif
</div>
@endsection