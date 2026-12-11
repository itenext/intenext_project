@extends('layouts.student')

@section('title', 'My Courses | Intenext Solutions')

@section('content')
<x-site.page-header title="My Courses" :subtitle="'Welcome, ' . $student->name"
    :breadcrumbs="[['Home', '/'], ['My Courses', null]]">
    <x-slot:actions>
        <a href="{{ route('courses.certification.index') }}" class="btn btn-light">Browse Programs</a>
        <a href="{{ route('student.certificates.index') }}" class="btn border border-white/40 text-white hover:bg-white hover:text-brand">My Certificates</a>
        <a href="{{ route('student.payments') }}" class="btn border border-white/40 text-white hover:bg-white hover:text-brand">My Payments</a>
        <form method="POST" action="{{ route('student.logout') }}">
            @csrf
            <button type="submit" class="btn border border-white/40 text-white hover:bg-white hover:text-brand">
                <i data-lucide="log-out" class="h-4 w-4"></i> Log Out
            </button>
        </form>
    </x-slot:actions>
</x-site.page-header>

<section class="section">
    <div class="container-x">
        @if(session('success'))
        <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('error') }}</div>
        @endif

        @unless($student->hasVerifiedEmail())
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <span>Please verify your email address <strong>{{ $student->email }}</strong> to be able to buy programs.</span>
            <a href="{{ route('student.verification.notice') }}" class="font-semibold underline">Verify now</a>
        </div>
        @endunless

        @if($enrollments->isEmpty())
        <div class="mx-auto max-w-xl rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <p class="text-base font-semibold text-brand-deep">You have not enrolled in any program yet.</p>
            <p class="mt-2 text-sm text-muted">Choose a certification program to begin learning.</p>
            <a href="{{ route('courses.certification.index') }}" class="btn btn-primary mt-5">View Certification Programs</a>
        </div>
        @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($enrollments as $enrollment)
            @php $course = $enrollment->course; @endphp
            <article class="card flex flex-col overflow-hidden !p-0">
                @if($course->thumbnail)
                <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" width="640" height="360" loading="lazy" class="aspect-[16/9] w-full object-cover">
                @else
                <div class="bg-hero flex aspect-[16/9] items-center justify-center">
                    <i data-lucide="{{ $course->icon ?: 'graduation-cap' }}" class="h-12 w-12 text-white/90"></i>
                </div>
                @endif

                <div class="flex flex-1 flex-col p-6">
                    <h2 class="text-lg font-bold">{{ $course->title }}</h2>

                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
                        @if($enrollment->isUsable())
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-700">Access active</span>
                        @else
                        <span class="rounded-full bg-slate-200 px-3 py-1 text-slate-700">Access ended</span>
                        @endif
                        @if($enrollment->passed_at)
                        <span class="rounded-full bg-accent-soft px-3 py-1 text-accent">Passed · {{ $enrollment->best_score }}%</span>
                        @endif
                    </div>

                    @if($enrollment->access_expires_at && $enrollment->isUsable())
                    <p class="mt-2 text-xs text-muted">Access until {{ $enrollment->access_expires_at->format('d M Y') }}</p>
                    @endif
                    @if($enrollment->passed_at)
                    @php
                    $certificate = \App\Models\Certificate::where('student_id', $student->id)
                    ->where('course_id', $course->id)->first();
                    @endphp
                    @if($certificate && $certificate->isValid())
                    <p class="mt-3 text-sm text-muted">Congratulations on passing! Your certificate is ready.</p>
                    <a href="{{ route('student.certificates.download', $certificate) }}" class="btn btn-outline mt-3 w-full">
                        <i data-lucide="download" class="h-4 w-4"></i> Download Certificate
                    </a>
                    @elseif($certificate)
                    <p class="mt-3 text-sm font-medium text-amber-700">This certificate has been revoked. Please contact us.</p>
                    @else
                    <p class="mt-3 text-sm text-muted">Congratulations on passing. Your certificate is being prepared.</p>
                    @endif
                    @endif

                    <div class="mt-auto pt-5">
                        @if($enrollment->isUsable())
                        <a href="{{ route('student.learn', $enrollment) }}" class="btn btn-primary w-full">
                            {{ $enrollment->passed_at ? 'Review material' : 'Continue learning' }} <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                        @elseif($course->is_active && (float) $course->fee > 0)
                        <a href="{{ route('courses.certification.buy', $course->slug) }}" class="btn btn-primary w-full">Buy again</a>
                        @else
                        <a href="/contact" class="btn btn-outline w-full">Contact us</a>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection