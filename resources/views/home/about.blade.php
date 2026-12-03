<section class="section">
    <div class="container-x grid items-center gap-12 lg:grid-cols-2">
        <div class="reveal">
            <p class="eyebrow">About Intenext</p>
            <h2 class="mt-3 text-3xl font-bold sm:text-4xl">Your Technology Partner for a Digital Future.</h2>
            <p class="mt-5 text-base leading-relaxed text-muted sm:text-lg">{{ $aboutText }}</p>
            <a href="/about" class="btn btn-outline mt-8">
                Know More About Us <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="reveal grid gap-4 sm:grid-cols-2">
            <div class="card">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="badge-check" class="h-5 w-5"></i>
                </span>
                <p class="mt-4 font-display text-lg font-bold text-brand-deep">Established {{ config('intenext.established') }}</p>
                <p class="mt-1 text-sm text-muted">A technology company with long-standing roots in Bihar.</p>
            </div>
            <div class="card">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="map-pin" class="h-5 w-5"></i>
                </span>
                <p class="mt-4 font-display text-lg font-bold text-brand-deep">Based in Patna</p>
                <p class="mt-1 text-sm text-muted">Focused on businesses across all 38 districts of Bihar.</p>
            </div>
            <div class="card sm:col-span-2">
                <p class="eyebrow">{{ config('intenext.tagline') }}</p>
                <p class="mt-2 font-display text-xl font-bold text-brand-deep">{{ config('intenext.statement') }}</p>
            </div>
        </div>
    </div>
</section>