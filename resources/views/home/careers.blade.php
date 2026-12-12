@php
$homeCareers = \App\Models\Career::open()->limit(3)->get();
@endphp

<section class="section bg-surface">
    <div class="container-x grid items-center gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <p class="eyebrow">Careers at Intenext</p>
            <h2 class="mt-3 text-3xl font-extrabold sm:text-4xl">Build your career with us</h2>
            <p class="mt-4 text-base leading-relaxed text-muted">
                Join a Patna-based technology company working on real projects across Bihar. We welcome experienced professionals, freshers and interns.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="/careers" class="btn btn-primary">Explore Careers <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
            </div>
        </div>

        <div class="lg:col-span-7">
            @if($homeCareers->isNotEmpty())
            <div class="space-y-3">
                @foreach($homeCareers as $career)
                <a href="{{ route('careers.show', $career->slug) }}" class="card reveal group flex flex-wrap items-center justify-between gap-3 !p-5">
                    <div>
                        <h3 class="text-base font-bold">{{ $career->title }}</h3>
                        <p class="mt-1 text-sm text-muted">{{ collect([$career->location, $career->employment_type, $career->experience])->filter()->implode(' · ') }}</p>
                    </div>
                    <span class="inline-flex items-center gap-2 text-sm font-semibold text-brand">
                        Apply <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                    </span>
                </a>
                @endforeach
            </div>
            @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="users" class="h-6 w-6"></i>
                </span>
                <p class="mt-4 text-base leading-relaxed text-ink/85">
                    We are always interested in connecting with talented individuals. Share your profile with us for future opportunities.
                </p>
                <a href="/contact" class="btn btn-outline mt-5">Share Your Profile</a>
            </div>
            @endif
        </div>
    </div>
</section>