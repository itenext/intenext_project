@php
$reasons = [
['layers', 'Complete Digital Solutions Under One Roof', 'Software, websites, marketing, branding and automation from a single team.'],
['map-pin', 'Bihar-Focused Market Understanding', 'We understand the businesses, institutions and audiences of Bihar.'],
['code', 'Custom Software Development', 'Software built around your processes, not the other way round.'],
['sparkles', 'Technology & AI Innovation', 'Modern tools and AI-powered applications applied where they genuinely help.'],
['megaphone', 'Digital Marketing Expertise', 'Search, social and lead-generation campaigns focused on real enquiries.'],
['life-buoy', 'Long-Term Technical Support', 'We stay with you after launch with maintenance and support.'],
];
@endphp

<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Why Choose Intenext" title="A partner you can build with"
            text="What you can expect when you work with Intenext Solutions." />

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($reasons as [$icon, $title, $text])
            <div class="card reveal">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand text-white">
                    <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
                </span>
                <h3 class="mt-5 text-lg font-bold">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $text }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>