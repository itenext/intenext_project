<style>
    .ht-l1,
    .ht-l2 {
        display: block;
    }

    .ht-l2 {
        color: #b9c3f0;
        margin-top: .15em;
        font-size: .7em;
    }

    @media (min-width: 1024px) {

        .ht-l1,
        .ht-l2 {
            font-size: clamp(1.5rem, 2.9vw, 3.6rem);
            white-space: nowrap;
            line-height: 1.1;
        }
    }
</style>
<section class="bg-hero bg-grid relative overflow-hidden text-white">
    {{-- soft background glows --}}
    <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-accent/30 blur-3xl"
        aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-40 -left-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"
        aria-hidden="true"></div>

    <div
        class="container-x relative grid items-center gap-12 pb-10 pt-16 sm:pt-20 lg:grid-cols-12 lg:gap-10 lg:pb-12 lg:pt-28">
        <div class="lg:col-span-7">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-white/80 backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                {{ config('intenext.tagline') }}
            </span>

            <h1
                class="mt-6 text-4xl font-extrabold leading-[1.05] text-white sm:text-5xl lg:text-6xl xl:text-[4.25rem]">
                @php
                    $heroParts = preg_split('/\s+(?=Since\s+\d{4}\s*$)/i', trim((string) ($hero['title'] ?? '')), 2);
                @endphp
                <span class="ht-l1">{{ $heroParts[0] }}</span>
                @if (isset($heroParts[1]))
                    <span class="ht-l2">{{ $heroParts[1] }}</span>
                @endif
            </h1>
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/90 sm:text-xl">{{ $hero['subtitle'] }}</p>
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/70">{{ $hero['text'] }}</p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="/services" class="btn btn-light px-7 py-3.5">
                    Explore Our Services <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="/get-a-quote"
                    class="btn border border-white/40 px-7 py-3.5 text-white hover:bg-white hover:text-brand">
                    Start Your Project
                </a>
            </div>

            <ul class="mt-9 flex flex-wrap gap-2" aria-label="What Intenext offers">
                @foreach(['Software Development', 'Website & E-commerce', 'Digital Marketing', 'Branding & Creative', 'Technology Training'] as $chip)
                    <li
                        class="rounded-full border border-white/20 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-white/80">
                        {{ $chip }}
                    </li>
                @endforeach
            </ul>
        </div>

        @if($serviceCategories->isNotEmpty())
            <div class="lg:col-span-5">
                <div
                    class="rounded-3xl border border-white/15 bg-white/10 p-5 shadow-2xl shadow-black/20 backdrop-blur sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs font-semibold uppercase tracking-widest text-white/60">What we do</p>
                        @if(config('intenext.established'))
                            <span class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-white">Since
                                {{ config('intenext.established') }}</span>
                        @endif
                    </div>

                    <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach($serviceCategories as $category)
                            <li>
                                <a href="/services/{{ $category->slug }}"
                                    class="group flex h-full items-center gap-3 rounded-2xl bg-white/10 p-3.5 transition duration-200 hover:-translate-y-0.5 hover:bg-white/20">
                                    <span
                                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand">
                                        <i data-lucide="{{ $category->icon ?: 'sparkles' }}" class="h-5 w-5"></i>
                                    </span>
                                    <span class="text-sm font-semibold leading-snug text-white">{{ $category->name }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
    @include('home.facts')
</section>