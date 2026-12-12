@extends('layouts.app')

@section('title', 'Careers at Intenext Solutions | Jobs, Internships & Fresher Opportunities in Patna')
@section('meta_description', 'Join Intenext Solutions in Patna, Bihar. Explore current openings, internships and fresher opportunities in software development, digital marketing and design.')

@php
// Openings are sorted into Jobs / Internships / Freshers from the existing job type and experience fields.
$kindOf = function ($c) {
$text = strtolower($c->employment_type . ' ' . $c->experience . ' ' . $c->title);
if (str_contains($text, 'intern')) return 'internship';
if (preg_match('/fresher|entry[- ]level/', $text)) return 'fresher';
return 'job';
};
$kindLabels = ['job' => 'Job', 'internship' => 'Internship', 'fresher' => 'Fresher'];

$counts = $careers->groupBy($kindOf)->map->count();
$type = request('type');
$shown = in_array($type, array_keys($kindLabels), true)
? $careers->filter(fn ($c) => $kindOf($c) === $type)->values()
: $careers;

$culture = [
['Real client work', 'Work on software, websites, marketing and creative projects for organisations across Bihar.', 'briefcase'],
['Learn by doing', 'Grow your skills on live projects, with support from experienced colleagues.', 'graduation-cap'],
['A Bihar-focused company', 'Be part of a Patna-based team working since ' . config('intenext.established') . ' to build Digital Bihar.', 'map-pin'],
['Open to every stage', 'We welcome experienced professionals, freshers and interns who are keen to learn.', 'users'],
];
@endphp

@section('content')
<x-site.page-header title="Careers at Intenext Solutions"
    subtitle="Build your career with a Patna-based technology and digital solutions company."
    :breadcrumbs="[['Home', '/'], ['Careers', null]]">
    <x-slot:actions>
        <a href="#openings" class="btn btn-light">View Openings <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
    </x-slot:actions>
</x-site.page-header>

{{-- Culture --}}
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Life at Intenext" title="Work that helps you grow"
            text="A practical, learning-focused environment where your work reaches real businesses and institutions." />

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($culture as [$title, $text, $icon])
            <div class="card reveal">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
                </span>
                <h3 class="mt-4 text-lg font-bold">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $text }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Openings --}}
<section id="openings" class="section scroll-mt-24 bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Current openings" title="Find your role"
            text="Jobs, internships and opportunities for freshers." />

        @if($careers->isNotEmpty())
        <div class="mt-8 flex flex-wrap justify-center gap-2" role="navigation" aria-label="Filter openings">
            @php
            $chips = ['' => ['All', $careers->count()]];
            foreach (['job' => 'Jobs', 'internship' => 'Internships', 'fresher' => 'Freshers'] as $k => $l) {
            if (($counts[$k] ?? 0) > 0) $chips[$k] = [$l, $counts[$k]];
            }
            @endphp
            @foreach($chips as $k => [$label, $n])
            <a href="{{ url('/careers') . ($k ? '?type=' . $k : '') }}#openings"
                class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ ($type ?? '') === (string) $k ? 'border-brand bg-brand text-white' : 'border-slate-300 bg-white text-brand hover:border-brand' }}">
                {{ $label }} <span class="opacity-70">({{ $n }})</span>
            </a>
            @endforeach
        </div>
        @endif

        @if($careers->isEmpty())
        <div class="mx-auto mt-12 max-w-2xl rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                <i data-lucide="users" class="h-7 w-7"></i>
            </span>
            <p class="mt-5 text-base leading-relaxed text-ink/85">
                We are always interested in connecting with talented individuals. Share your profile with us for future opportunities.
            </p>
            <a href="/contact" class="btn btn-primary mt-6">Share Your Profile</a>
        </div>
        @elseif($shown->isEmpty())
        <p class="mt-12 text-center text-muted">No openings in this category right now. <a href="/careers#openings" class="font-semibold text-accent underline">See all openings</a>.</p>
        @else
        <div class="mx-auto mt-10 grid max-w-5xl gap-5 md:grid-cols-2">
            @foreach($shown as $career)
            @php $kind = $kindOf($career); @endphp
            <a href="{{ route('careers.show', $career->slug) }}" class="card reveal group flex flex-col">
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-accent-soft px-3 py-1 text-accent">{{ $kindLabels[$kind] }}</span>
                    @if($career->employment_type)
                    <span class="rounded-full bg-surface px-3 py-1 text-muted">{{ $career->employment_type }}</span>
                    @endif
                </div>

                <h3 class="mt-3 text-lg font-bold">{{ $career->title }}</h3>
                <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted">
                    @if($career->location)<span class="inline-flex items-center gap-1"><i data-lucide="map-pin" class="h-3.5 w-3.5"></i>{{ $career->location }}</span>@endif
                    @if($career->department)<span class="inline-flex items-center gap-1"><i data-lucide="briefcase" class="h-3.5 w-3.5"></i>{{ $career->department }}</span>@endif
                    @if($career->experience)<span class="inline-flex items-center gap-1"><i data-lucide="clock" class="h-3.5 w-3.5"></i>{{ $career->experience }}</span>@endif
                </p>

                <p class="mt-3 text-sm leading-relaxed text-ink/80">
                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $career->description), 140) }}
                </p>

                <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-5">
                    @if($career->closing_date)
                    <span class="text-xs text-muted">Apply by {{ $career->closing_date->format('d M Y') }}</span>
                    @else
                    <span></span>
                    @endif
                    <span class="inline-flex items-center gap-2 text-sm font-semibold text-brand">
                        Apply Now <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>

<x-site.cta-band title="Do not see the right role?" text="Send us your profile and we will get in touch when a suitable opportunity opens."
    primaryLabel="Share Your Profile" primaryUrl="/contact" secondaryLabel="About Intenext" secondaryUrl="/about" />
@endsection