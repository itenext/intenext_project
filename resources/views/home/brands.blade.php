@php
$brandList = \App\Models\Brand::active()->get();
$count = $brandList->count();
@endphp

@if($count > 0)
@php
// Few brands: repeat them so each strip is long enough to scroll smoothly.
$row = collect();
for ($i = 0; $i < max(1, (int) ceil(10 / $count)); $i++) {
    $row=$row->concat($brandList);
    }
    $rows = $count >= 4 ? [[$row, false], [$row->reverse()->values(), true]] : [[$row, false]];
    $duration = max(30, $row->count() * 4);
    @endphp
    <section class="section" aria-labelledby="brands-heading">
        <div class="container-x">
            <x-ui.section-heading eyebrow="Trusted Brands & Digital Initiatives" title="Brands That Trust Our Digital Expertise"
                text="Platforms, initiatives and organisations we build, support and partner with." />
        </div>

        <div id="brand-marquee" class="marquee mt-12 space-y-4" role="region" aria-label="Brands and initiatives">
            @foreach($rows as [$items, $reverse])
            <div class="marquee-row">
                <div class="marquee-track {{ $reverse ? 'reverse' : '' }}" style="--marquee-duration: {{ $duration }}s">
                    <div class="marquee-group">
                        @foreach($items as $brand)
                        @include('home._brand-tile', ['brand' => $brand, 'hidden' => false])
                        @endforeach
                    </div>
                    <div class="marquee-group" aria-hidden="true">
                        @foreach($items as $brand)
                        @include('home._brand-tile', ['brand' => $brand, 'hidden' => true])
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="container-x mt-10 text-center">
            <a href="/brands" class="btn btn-outline">View All Brands &amp; Initiatives</a>
        </div>

        {{-- One shared info card that follows the hovered logo (filled by app.js) --}}
        <div id="brand-pop" role="tooltip"
            class="fixed left-0 top-0 z-[60] hidden w-72 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xl shadow-brand/20">
            <p data-pop-name class="font-display text-base font-bold text-brand-deep"></p>
            <p data-pop-meta class="mt-1 text-xs font-semibold uppercase tracking-wide text-accent"></p>
            <p data-pop-desc class="mt-2 text-sm leading-relaxed text-muted"></p>
            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-semibold">
                <a data-pop-more href="#" class="text-brand hover:text-accent">View details &rarr;</a>
                <a data-pop-site href="#" target="_blank" rel="noopener noreferrer" class="hidden text-accent hover:underline">Visit website &#8599;</a>
            </div>
        </div>
    </section>
    @endif