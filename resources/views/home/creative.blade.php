@php
// Link target: the Branding / Creative service category, if it exists.
$creativeCategory = \App\Models\ServiceCategory::active()
->where(fn ($q) => $q->where('name', 'like', '%Brand%')->orWhere('name', 'like', '%Creative%'))
->first();
$creativeUrl = $creativeCategory ? '/services/' . $creativeCategory->slug : '/portfolio';

// Real company projects only: portfolio items filed under a branding / creative / design category.
$creativeProjects = \App\Models\Project::active()
->whereNotNull('thumbnail')
->whereHas('category', fn ($q) => $q->where(fn ($w) => $w
->where('name', 'like', '%Brand%')->orWhere('name', 'like', '%Creative%')
->orWhere('name', 'like', '%Design%')->orWhere('name', 'like', '%Graphic%')))
->with('category')->limit(4)->get();

$creativeServices = [
['Logo & Brand Identity Design', 'Distinctive logos and complete identity systems that make your business easy to remember.', 'badge-check'],
['Business Branding', 'A consistent look and voice across your stationery, signage, website and communication.', 'compass'],
['Social Media Creatives', 'Scroll-stopping posts, reels and ad creatives designed for your audience.', 'megaphone'],
['Packaging Design', 'Product packaging and labels that stand out on the shelf.', 'layers'],
['UI/UX Design', 'Clean, usable interfaces for websites, apps and software products.', 'palette'],
['Marketing & Promotional Designs', 'Brochures, flyers, banners and campaign material that carry your message clearly.', 'sparkles'],
];
$hasShowcase = $creativeProjects->isNotEmpty();
@endphp

<section class="bg-hero relative overflow-hidden text-white">
    <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-accent/25 blur-3xl" aria-hidden="true"></div>

    <div class="container-x section relative">
        <div class="max-w-3xl">
            <p class="eyebrow text-white/70">Branding &amp; Creative Studio</p>
            <h2 class="mt-3 text-3xl font-extrabold text-white sm:text-4xl lg:text-5xl">Creative Ideas. Powerful Brand Identity.</h2>
            <p class="mt-4 text-lg leading-relaxed text-white/80">From distinctive brand identities to impactful digital creatives, we help businesses build a memorable presence.</p>
        </div>

        <div class="mt-12 {{ $hasShowcase ? 'grid items-start gap-8 lg:grid-cols-12' : '' }}">
            <div class="grid gap-4 sm:grid-cols-2 {{ $hasShowcase ? 'lg:col-span-7' : 'lg:col-span-12 lg:grid-cols-3' }}">
                @foreach($creativeServices as [$name, $text, $icon])
                <div class="reveal group rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur transition duration-300 hover:-translate-y-1 hover:border-white/30 hover:bg-white/15">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white text-brand transition group-hover:scale-110">
                        <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                    </span>
                    <h3 class="mt-4 text-base font-bold text-white">{{ $name }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $text }}</p>
                </div>
                @endforeach
            </div>

            @if($hasShowcase)
            <div class="grid grid-cols-2 gap-4 lg:col-span-5">
                @foreach($creativeProjects->chunk(2) as $i => $column)
                <div class="space-y-4 {{ $i === 1 ? 'mt-8' : '' }}">
                    @foreach($column as $project)
                    <a href="/portfolio/{{ $project->slug }}" class="group relative block overflow-hidden rounded-2xl border border-white/15">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                            width="400" height="500" loading="lazy"
                            class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-deep/90 to-transparent p-4 pt-10">
                            <span class="block text-sm font-semibold text-white">{{ $project->title }}</span>
                            @if($project->category)
                            <span class="block text-xs text-white/70">{{ $project->category->name }}</span>
                            @endif
                        </span>
                    </a>
                    @endforeach
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="mt-10">
            <a href="{{ $creativeUrl }}" class="btn btn-light px-7 py-3.5">
                Explore Our Creative Studio <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</section>