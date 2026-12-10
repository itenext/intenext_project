@php $isCert = $course->type === 'certification'; @endphp

<a href="{{ $course->url() }}" class="card reveal group flex flex-col overflow-hidden !p-0">
    @if($course->thumbnail)
    <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}"
        width="640" height="360" loading="lazy" class="aspect-[16/9] w-full object-cover">
    @else
    <div class="bg-hero flex aspect-[16/9] items-center justify-center">
        <i data-lucide="{{ $course->icon ?: 'graduation-cap' }}" class="h-12 w-12 text-white/90"></i>
    </div>
    @endif

    <div class="flex flex-1 flex-col p-6">
        <p class="eyebrow">{{ $isCert ? 'Online certification' : 'Classroom training' }}</p>
        <h3 class="mt-2 text-lg font-bold">{{ $course->title }}</h3>

        @if($course->short_description)
        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $course->short_description }}</p>
        @endif

        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-5">
            <span class="font-display text-lg font-extrabold text-brand-deep">
                {{ $course->fee_label ?? ($isCert ? 'Fee to be announced' : 'Fees on request') }}
            </span>
            @if($course->duration)
            <span class="inline-flex items-center gap-1 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent">
                <i data-lucide="clock" class="h-3.5 w-3.5"></i>{{ $course->duration }}
            </span>
            @endif
        </div>

        <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand">
            View details <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
        </span>
    </div>
</a>