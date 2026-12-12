@if($serviceCategories->isNotEmpty())
<style>
    /* Mobile: cards become a horizontal swipe row. Tablet/desktop keep the grid. */
    @media (max-width: 767px) {
        .hs-scroll {
            display: flex;
            gap: 1rem;
            margin-inline: -1rem;
            padding: 0.25rem 1rem 1.25rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-padding-inline: 1rem;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .hs-scroll::-webkit-scrollbar {
            display: none;
        }

        .hs-scroll>* {
            flex: 0 0 85%;
            max-width: 22rem;
            scroll-snap-align: start;
        }
    }
</style>
<section class="section bg-surface">
    <div class="container-x">

        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl">
                <p class="eyebrow">Our Services</p>
                <h2 class="mt-3 text-3xl font-extrabold sm:text-4xl lg:text-5xl">Complete digital solutions under one roof</h2>
                <p class="mt-4 text-base leading-relaxed text-muted sm:text-lg">From software to marketing, everything your organisation needs to grow digitally.</p>
            </div>
            <a href="/services" class="btn btn-outline">All Services <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
        </div>

        <div class="hs-scroll mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($serviceCategories as $category)
            @php
            $shown = $category->services->take(5);
            $more = $category->services->count() - $shown->count();
            @endphp
            <a href="/services/{{ $category->slug }}"
                class="reveal group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-brand/40 hover:shadow-2xl hover:shadow-brand/15">

                {{-- accent line that grows on hover --}}
                <span class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 transition duration-500 group-hover:scale-x-100"
                    style="background-image:linear-gradient(90deg,#30385f,#5268b5)" aria-hidden="true"></span>

                @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                    width="640" height="360" loading="lazy" class="aspect-[16/9] w-full object-cover">
                @endif

                <div class="flex flex-1 flex-col p-7">
                    <div class="flex items-start justify-between">
                        <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl text-white shadow-lg shadow-brand/25 transition duration-300 group-hover:scale-105"
                            style="background-image:linear-gradient(135deg,#30385f,#5268b5)">
                            <i data-lucide="{{ $category->icon ?: 'sparkles' }}" class="h-7 w-7"></i>
                        </span>
                        <span class="font-display text-5xl font-extrabold leading-none text-brand/10 transition group-hover:text-accent/25" aria-hidden="true">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <h3 class="mt-6 text-xl font-bold">{{ $category->name }}</h3>

                    @if($category->short_description)
                    <p class="mt-2 line-clamp-3 min-h-[4.5rem] text-sm leading-relaxed text-muted">{{ $category->short_description }}</p>
                    @endif

                    @if($shown->isNotEmpty())
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach($shown as $service)
                        <li class="rounded-full bg-surface px-3 py-1 text-xs font-medium text-ink/80">{{ $service->name }}</li>
                        @endforeach
                        @if($more > 0)
                        <li class="rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent">+{{ $more }} more</li>
                        @endif
                    </ul>
                    @endif

                    <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-5">
                        <span class="text-sm font-semibold text-brand">Explore this service</span>
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-surface text-brand transition duration-300 group-hover:bg-brand group-hover:text-white">
                            <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5"></i>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Soft call to action --}}
        <div class="mt-12 flex flex-col items-center justify-between gap-4 rounded-3xl border border-slate-200/80 bg-white p-6 text-center shadow-sm sm:flex-row sm:p-8 sm:text-left">
            <div>
                <h3 class="text-lg font-bold sm:text-xl">Not sure which service you need?</h3>
                <p class="mt-1 text-sm text-muted">Tell us about your idea and our team will suggest the right solution.</p>
            </div>
            <a href="/get-a-quote" class="btn btn-primary shrink-0">Get a Free Consultation</a>
        </div>
    </div>
</section>
@endif