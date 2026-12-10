@php
$reasons = \App\Models\WebsiteSetting::getJson('why_choose', \App\Support\SiteDefaults::WHY_CHOOSE);
@endphp

<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Why Choose Intenext" title="A partner you can build with"
            text="What you can expect when you work with Intenext Solutions." />

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($reasons as $reason)
            <div class="card reveal">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand text-white">
                    <i data-lucide="{{ $reason['icon'] ?? 'sparkles' }}" class="h-6 w-6"></i>
                </span>
                <h3 class="mt-5 text-lg font-bold">{{ $reason['title'] ?? '' }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $reason['text'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>