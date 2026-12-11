@extends('layouts.admin')

@section('title', 'Materials: ' . $course->title)
@section('heading', 'Learning Materials')

@section('content')
<a href="{{ route('admin.materials.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> All programs
</a>

<div class="mt-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-xl font-bold">{{ $course->title }}</h2>
    <a href="{{ route('admin.quiz.show', $course) }}" class="btn btn-outline !py-2">Manage quiz</a>
</div>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.materials.store', $course) }}" enctype="multipart/form-data"
    class="mt-3 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
    @csrf
    <h3 class="mb-4 text-base font-bold">Add material</h3>
    @include('admin.materials._fields', ['material' => new \App\Models\LearningMaterial(), 'idp' => 'new', 'nextOrder' => $nextOrder])
    <button type="submit" class="btn btn-primary mt-5 !py-2.5">Add material</button>
</form>

<div class="mt-6 space-y-3">
    @forelse($materials as $material)
    <details class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-3">
            <span class="font-semibold text-brand-deep">{{ $material->sort_order }}. {{ $material->title }}</span>
            <span class="flex items-center gap-2 text-xs font-semibold">
                <span class="rounded-full bg-accent-soft px-2.5 py-1 text-accent">{{ \App\Models\LearningMaterial::TYPES[$material->type] ?? $material->type }}</span>
                <span class="rounded-full px-2.5 py-1 {{ $material->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">{{ $material->is_active ? 'Active' : 'Hidden' }}</span>
            </span>
        </summary>

        <form method="POST" action="{{ route('admin.materials.update', [$course, $material]) }}" enctype="multipart/form-data" class="mt-5">
            @csrf
            @method('PUT')
            @include('admin.materials._fields', ['material' => $material, 'idp' => 'm' . $material->id, 'nextOrder' => $nextOrder])
            <button type="submit" class="btn btn-outline mt-5 !py-2">Save material</button>
        </form>

        <form method="POST" action="{{ route('admin.materials.destroy', [$course, $material]) }}" class="mt-4 border-t border-slate-200 pt-4"
            onsubmit="return confirm('Delete this material permanently? A PDF file is deleted too.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-full border border-red-200 px-4 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete material</button>
        </form>
    </details>
    @empty
    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">No material yet. Add the first one above.</p>
    @endforelse
</div>
@endsection