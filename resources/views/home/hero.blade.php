<section class="bg-hero bg-grid relative overflow-hidden text-white">
    <div class="container-x grid items-center gap-12 py-20 lg:grid-cols-2 lg:py-28">
        <div>
            <p class="eyebrow text-white/70">{{ config('intenext.tagline') }}</p>
            <h1 class="mt-4 text-4xl font-extrabold text-white sm:text-5xl lg:text-6xl">{{ $hero['title'] }}</h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/85">{{ $hero['subtitle'] }}</p>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-white/70">{{ $hero['text'] }}</p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="/services" class="btn btn-light">
                    Explore Our Services <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="/get-a-quote" class="btn border border-white/40 text-white hover:bg-white hover:text-brand">
                    Start Your Project
                </a>
            </div>
        </div>

        @if($serviceCategories->isNotEmpty())
        <div class="hidden lg:block">
            <div class="rounded-3xl border border-white/15 bg-white/10 p-6 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-widest text-white/60">What we do</p>
                <ul class="mt-4 space-y-3">
                    @foreach($serviceCategories as $category)
                    <li class="flex items-center gap-4 rounded-2xl bg-white/10 p-4">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-brand">
                            <i data-lucide="{{ $category->icon ?: 'sparkles' }}" class="h-5 w-5"></i>
                        </span>
                        <span class="text-sm font-semibold text-white">{{ $category->name }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
    </div>
</section>