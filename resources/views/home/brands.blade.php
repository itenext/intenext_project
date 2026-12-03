@if($brands->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Trusted Brands & Digital Initiatives" title="Platforms and initiatives we are part of"
            text="Brands and initiatives we own, build, support or partner with." />

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach($brands as $brand)
            <a href="/brands/{{ $brand->slug }}" class="card reveal group flex flex-col">
                @if($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }} logo"
                    width="56" height="56" loading="lazy" class="h-14 w-14 rounded-xl object-contain">
                @else
                <span class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-brand font-display text-xl font-bold text-white">
                    {{ mb_substr($brand->name, 0, 1) }}
                </span>
                @endif

                <span class="mt-4 inline-flex w-fit rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent">
                    {{ $brand->relationship_label }}
                </span>
                <h3 class="mt-3 text-lg font-bold">{{ $brand->name }}</h3>
                @if($brand->short_description)
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $brand->short_description }}</p>
                @endif
            </a>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="/brands" class="btn btn-outline">View All Brands & Initiatives</a>
        </div>
    </div>
</section>
@endif