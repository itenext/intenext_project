@extends('layouts.student')

@section('title', 'My Certificates | Intenext Solutions')

@section('content')
<x-site.page-header title="My Certificates" subtitle="Download and share your verified certificates"
    :breadcrumbs="[['Home', '/'], ['My Courses', route('student.dashboard')], ['My Certificates', null]]">
</x-site.page-header>

<section class="section">
    <div class="container-x">
        @if(session('error'))
        <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('error') }}</div>
        @endif

        @if($certificates->isEmpty())
        <div class="mx-auto max-w-xl rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <p class="text-base font-semibold text-brand-deep">No certificates yet.</p>
            <p class="mt-2 text-sm text-muted">Pass the assessment of a program to receive your certificate.</p>
            <a href="{{ route('student.dashboard') }}" class="btn btn-primary mt-5">Go to My Courses</a>
        </div>
        @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($certificates as $c)
            <article class="card flex flex-col">
                <h2 class="text-lg font-bold">{{ $c->course_title }}</h2>
                <p class="mt-2 text-sm text-muted">Issued {{ $c->issued_on->format('d M Y') }}</p>
                <p class="mt-1 font-mono text-xs text-muted">{{ $c->certificate_no }}</p>

                @if($c->isValid())
                <div class="mt-auto flex flex-wrap gap-2 pt-5">
                    <a href="{{ route('student.certificates.download', $c) }}" class="btn btn-primary">
                        <i data-lucide="download" class="h-4 w-4"></i> Download PDF
                    </a>
                    <a href="{{ route('certificates.verify', $c->certificate_no) }}" target="_blank" rel="noopener" class="btn btn-outline">Verification page</a>
                </div>
                @else
                <p class="mt-auto pt-5 text-sm font-semibold text-amber-700">Revoked</p>
                @endif
            </article>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection