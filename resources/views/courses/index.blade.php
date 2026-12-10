@extends('layouts.app')

@section('title', 'Courses & Programs | Intenext Solutions')
@section('meta_description', 'Online certification programs, classroom training at our training center, and workshops and bootcamps for colleges, from Intenext Solutions.')

@php
$compare = [
['Who it is for', 'Individual students', 'Learners who want classroom training', 'Colleges and universities'],
['Format', 'Online, at your own pace', 'Offline, at our training center', 'At your institution'],
['How you join', 'Register and pay online', 'Apply, and our team contacts you', 'Send an enquiry and receive a quotation'],
['Payment', 'Online, for each program', 'No online payment needed to apply', 'By quotation, no online checkout'],
['You receive', 'A certificate after passing the assessment', 'Training in a confirmed batch', 'A workshop or bootcamp for your students'],
];
@endphp

@section('content')
<x-site.page-header title="Courses & Programs"
    subtitle="Learn with Intenext: online certifications for students, classroom training at our training center, and workshops for colleges and universities."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', null]]" />

<section class="section">
    <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-3">
            @foreach($categories as $c)
            <article class="card reveal flex flex-col overflow-hidden !p-0">
                <div class="bg-hero flex aspect-[16/9] items-center justify-center">
                    <i data-lucide="{{ $c['icon'] }}" class="h-14 w-14 text-white/90"></i>
                </div>

                <div class="flex flex-1 flex-col p-6">
                    <p class="eyebrow">{{ $c['tag'] }}</p>
                    <h2 class="mt-2 text-xl font-bold">{{ $c['title'] }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $c['text'] }}</p>

                    <ul class="mt-4 space-y-2 text-sm text-ink/80">
                        @foreach($c['points'] as $point)
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-accent"></i>{{ $point }}
                        </li>
                        @endforeach
                    </ul>

                    <div class="mt-auto flex items-center justify-between border-t border-slate-200/70 pt-4 text-sm">
                        <span class="text-muted">{{ $c['stat'] }}</span>
                        <span class="font-semibold text-brand-deep">{{ $c['price'] }}</span>
                    </div>

                    <a href="{{ $c['url'] }}" class="btn btn-primary mt-5 w-full">
                        {{ $c['cta'] }} <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Compare" title="Which program is right for you?" />

        <div class="mt-10 overflow-x-auto rounded-2xl border border-slate-200/70 bg-white">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold"></th>
                        <th class="px-5 py-3 font-semibold">Certification Programs</th>
                        <th class="px-5 py-3 font-semibold">Professional Training</th>
                        <th class="px-5 py-3 font-semibold">College Workshops</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($compare as [$label, $a, $b, $c])
                    <tr>
                        <td class="px-5 py-3 font-semibold text-brand-deep">{{ $label }}</td>
                        <td class="px-5 py-3 text-ink/85">{{ $a }}</td>
                        <td class="px-5 py-3 text-ink/85">{{ $b }}</td>
                        <td class="px-5 py-3 text-ink/85">{{ $c }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

<x-site.cta-band title="Not sure which program fits?" text="Tell us your goal and our team will help you choose."
    primaryLabel="Contact Us" primaryUrl="/contact" secondaryLabel="Get a Quote" secondaryUrl="/get-a-quote" />
@endsection