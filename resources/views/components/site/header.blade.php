@php
$services = \App\Support\Nav::serviceCategories();
$courseLinks = [
['Certification Programs', '/courses/certification'],
['Professional Training Courses', '/courses/training'],
['College Workshops & Bootcamps', '/courses/workshops'],
];
$links = [
['Industries', '/industries', 'industries*'],
['Portfolio', '/portfolio', 'portfolio*'],
['Brands', '/brands', 'brands*'],
['Blog', '/blog', 'blog*'],
];
@endphp

<header id="site-header" class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur transition-shadow">
    <div class="container-x flex h-20 items-center justify-between gap-6">

        <a href="{{ url('/') }}" class="flex shrink-0 items-center" aria-label="{{ config('intenext.name') }} home">
            <img src="{{ asset('images/logo/intenext-logo.webp') }}" alt="{{ config('intenext.name') }} logo"
                width="64" height="64" class="h-14 w-14 object-contain">
        </a>

        {{-- Desktop navigation --}}
        <nav class="hidden items-center gap-1 xl:flex" aria-label="Primary">
            <a href="{{ url('/') }}" class="nav-link" @if(request()->is('/')) aria-current="page" @endif>Home</a>
            <a href="/about" class="nav-link" @if(request()->is('about*')) aria-current="page" @endif>About</a>

            <div class="group relative">
                <a href="/services" class="nav-link" @if(request()->is('services*')) aria-current="page" @endif>
                    Services <i data-lucide="chevron-down" class="h-4 w-4"></i>
                </a>
                <div class="invisible absolute left-0 top-full w-72 translate-y-1 pt-2 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-2 shadow-xl shadow-brand/10">
                        @foreach($services as $service)
                        <a href="/services/{{ $service['slug'] }}" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-ink/80 transition hover:bg-surface hover:text-brand">
                            {{ $service['name'] }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="group relative">
                <a href="/courses" class="nav-link" @if(request()->is('courses*')) aria-current="page" @endif>
                    Courses &amp; Programs <i data-lucide="chevron-down" class="h-4 w-4"></i>
                </a>
                <div class="invisible absolute left-0 top-full w-72 translate-y-1 pt-2 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-2 shadow-xl shadow-brand/10">
                        @foreach($courseLinks as [$label, $href])
                        <a href="{{ $href }}" class="block rounded-xl px-4 py-2.5 text-sm font-medium text-ink/80 transition hover:bg-surface hover:text-brand">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            @foreach($links as [$label, $href, $pattern])
            <a href="{{ $href }}" class="nav-link" @if(request()->is($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach

            <a href="/contact" class="nav-link" @if(request()->is('contact*')) aria-current="page" @endif>Contact</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="/get-a-quote" class="btn btn-primary hidden sm:inline-flex">Get a Quote</a>

            <button id="nav-toggle" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 text-brand xl:hidden"
                aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle menu">
                <span data-open-icon><i data-lucide="menu" class="h-6 w-6"></i></span>
                <span data-close-icon class="hidden"><i data-lucide="x" class="h-6 w-6"></i></span>
            </button>
        </div>
    </div>

    {{-- Mobile navigation --}}
    <div id="mobile-menu" class="hidden max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-slate-200/70 bg-white xl:hidden">
        <nav class="container-x flex flex-col gap-1 py-4" aria-label="Mobile">
            <a href="{{ url('/') }}" class="nav-link">Home</a>
            <a href="/about" class="nav-link">About</a>

            <details class="group">
                <summary class="nav-link cursor-pointer list-none justify-between">
                    Services <i data-lucide="chevron-down" class="h-4 w-4 transition group-open:rotate-180"></i>
                </summary>
                <div class="ml-3 mt-1 flex flex-col border-l border-slate-200 pl-3">
                    <a href="/services" class="nav-link">All Services</a>
                    @foreach($services as $service)
                    <a href="/services/{{ $service['slug'] }}" class="nav-link">{{ $service['name'] }}</a>
                    @endforeach
                </div>
            </details>

            <details class="group">
                <summary class="nav-link cursor-pointer list-none justify-between">
                    Courses &amp; Programs <i data-lucide="chevron-down" class="h-4 w-4 transition group-open:rotate-180"></i>
                </summary>
                <div class="ml-3 mt-1 flex flex-col border-l border-slate-200 pl-3">
                    <a href="/courses" class="nav-link">All Courses &amp; Programs</a>
                    @foreach($courseLinks as [$label, $href])
                    <a href="{{ $href }}" class="nav-link">{{ $label }}</a>
                    @endforeach
                </div>
            </details>

            @foreach($links as [$label, $href])
            <a href="{{ $href }}" class="nav-link">{{ $label }}</a>
            @endforeach
            <a href="/contact" class="nav-link">Contact</a>
            <a href="/get-a-quote" class="btn btn-primary mt-3">Get a Quote</a>
        </nav>
    </div>
</header>