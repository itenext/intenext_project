@if($serviceCategories->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Our Services" title="Complete digital solutions under one roof"
            text="From software to marketing, everything your organisation needs to grow digitally." />

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($serviceCategories as $category)
            <a href="/services/{{ $category->slug }}" class="card reveal group flex flex-col">
                @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                    width="640" height="360" loading="lazy"
                    class="-mx-6 -mt-6 mb-5 aspect-[16/9] w-[calc(100%+3rem)] max-w-none rounded-t-2xl object-cover">
                @endif
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent-soft text-accent transition group-hover:bg-brand group-hover:text-white">
                    <i data-lucide="{{ $category->icon ?: 'sparkles' }}" class="h-6 w-6"></i>
                </span>
                <h3 class="mt-5 text-xl font-bold">{{ $category->name }}</h3>

                @if($category->short_description)
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $category->short_description }}</p>
                @endif

                @if($category->services->isNotEmpty())
                <ul class="mt-4 space-y-2 text-sm text-ink/80">
                    @foreach($category->services->take(4) as $service)
                    <li class="flex items-center gap-2">
                        <i data-lucide="check" class="h-4 w-4 shrink-0 text-accent"></i>{{ $service->name }}
                    </li>
                    @endforeach
                </ul>
                @endif

                <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                    Explore <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i>
                </span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif