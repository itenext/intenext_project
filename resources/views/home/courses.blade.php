@php
$homeCourses = \App\Models\Course::ofType('certification')->published()
->orderByDesc('is_featured')->ordered()->limit(4)->get();

$courseCategories = [
['Certification Programs', 'Learn online at your own pace, pass the assessment and earn a certificate that can be verified online.', '/courses/certification', 'award', 'Online'],
['Professional Training', 'Classroom training at our training center with practical projects and guidance from our team.', '/courses/training', 'school', 'Offline classroom'],
['College Workshops & Bootcamps', 'Technical workshops and bootcamps for government and private colleges and universities.', '/courses/workshops', 'building-2', 'At your campus'],
];
@endphp

<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Courses & Learning Programs" title="Build skills with Intenext training"
            text="Technology training for students, professionals and institutions." />

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach($courseCategories as [$title, $text, $href, $icon, $tag])
            <a href="{{ $href }}" class="card reveal group flex flex-col">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent-soft text-accent transition group-hover:bg-brand group-hover:text-white">
                    <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
                </span>
                <span class="mt-4 inline-flex w-fit rounded-full bg-surface px-3 py-1 text-xs font-semibold text-muted">{{ $tag }}</span>
                <h3 class="mt-3 text-xl font-bold">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $text }}</p>
                <span class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-semibold text-brand">
                    Explore <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                </span>
            </a>
            @endforeach
        </div>

        @if($homeCourses->isNotEmpty())
        <div class="mt-14">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h3 class="text-2xl font-bold">Popular certification programs</h3>
                <a href="/courses/certification" class="text-sm font-semibold text-accent hover:underline">View all programs</a>
            </div>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($homeCourses as $item)
                @include('courses._card', ['course' => $item])
                @endforeach
            </div>
        </div>
        @endif

        <div class="mt-10 text-center">
            <a href="/courses" class="btn btn-outline">All Courses &amp; Programs</a>
        </div>
    </div>
</section>