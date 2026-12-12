@php
$services = \App\Support\Nav::serviceCategories();
$courseLinks = [
['Certification Programs', '/courses/certification', 'Online courses with an assessment and certificate', 'award'],
['Professional Training', '/courses/training', 'Offline classroom training at our center', 'school'],
['College Workshops & Bootcamps', '/courses/workshops', 'Technical workshops for colleges', 'building-2'],
];
$links = [
['Industries', '/industries', 'industries*'],
['Portfolio', '/portfolio', 'portfolio*'],
['Brands', '/brands', 'brands*'],
['Careers', '/careers', 'careers*'],
];
$studentIn = auth('student')->check();
@endphp

<header id="site-header" class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur">

    {{-- Top bar: hides on scroll --}}
    <div class="topbar hidden bg-brand-deep text-xs text-white/80 lg:block">
        <div class="container-x flex h-10 items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                @if(config('intenext.phone'))
                <a href="tel:{{ preg_replace('/[^\d+]/', '', config('intenext.phone')) }}" class="inline-flex items-center gap-1.5 transition hover:text-white">
                    <i data-lucide="phone" class="h-3.5 w-3.5"></i> {{ config('intenext.phone') }}
                </a>
                @endif
                @if(config('intenext.email'))
                <a href="mailto:{{ config('intenext.email') }}" class="inline-flex items-center gap-1.5 transition hover:text-white">
                    <i data-lucide="mail" class="h-3.5 w-3.5"></i> {{ config('intenext.email') }}
                </a>
                @endif
                @unless(config('intenext.phone') || config('intenext.email'))
                <span class="font-medium tracking-wide">{{ config('intenext.tagline') }}</span>
                @endunless
            </div>

            <div class="flex items-center gap-5 font-semibold">
                @if($studentIn)
                <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-1.5 text-white transition hover:text-white/80">
                    <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i> My Courses
                </a>
                @else
                <a href="{{ route('student.login') }}" class="inline-flex items-center gap-1.5 transition hover:text-white">
                    <i data-lucide="graduation-cap" class="h-3.5 w-3.5"></i> Student Login
                </a>
                @endif
                <span class="h-3 w-px bg-white/25" aria-hidden="true"></span>
                <a href="{{ route('employee.login') }}" class="inline-flex items-center gap-1.5 transition hover:text-white">
                    <i data-lucide="briefcase" class="h-3.5 w-3.5"></i> Employee Login
                </a>
            </div>
        </div>
    </div>

    <div class="container-x flex h-20 items-center justify-between gap-6">

        <a href="{{ url('/') }}" class="flex shrink-0 items-center" aria-label="{{ config('intenext.name') }} home">
            <img src="{{ asset('images/logo/intenext-logo.webp') }}" alt="{{ config('intenext.name') }} logo"
                width="72" height="72" class="h-[4.25rem] w-[4.25rem] object-contain">
        </a>

        {{-- Desktop navigation --}}
        <nav class="hidden items-center gap-0.5 xl:flex" aria-label="Primary">
            <a href="{{ url('/') }}" class="nav-link" @if(request()->is('/')) aria-current="page" @endif>Home</a>
            <a href="/about" class="nav-link" @if(request()->is('about*')) aria-current="page" @endif>About</a>

            <div class="group relative">
                <a href="/services" class="nav-link" @if(request()->is('services*')) aria-current="page" @endif>
                    Services <i data-lucide="chevron-down" class="h-4 w-4 transition group-hover:rotate-180"></i>
                </a>
                <div class="invisible absolute left-0 top-full w-80 translate-y-1 pt-3 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-xl shadow-brand/10">
                        <p class="eyebrow px-5 pb-1 pt-4">Our services</p>
                        <div class="p-2 pt-1">
                            @foreach($services as $service)
                            <a href="/services/{{ $service['slug'] }}" class="group/item flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-medium text-ink/80 transition hover:bg-surface hover:text-brand">
                                {{ $service['name'] }}
                                <i data-lucide="arrow-right" class="h-4 w-4 -translate-x-1 text-accent opacity-0 transition group-hover/item:translate-x-0 group-hover/item:opacity-100"></i>
                            </a>
                            @endforeach
                        </div>
                        <a href="/services" class="flex items-center justify-between border-t border-slate-100 bg-surface px-5 py-3 text-sm font-semibold text-brand transition hover:text-accent">
                            View all services <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="group relative">
                <a href="/courses" class="nav-link" @if(request()->is('courses*')) aria-current="page" @endif>
                    Courses &amp; Programs <i data-lucide="chevron-down" class="h-4 w-4 transition group-hover:rotate-180"></i>
                </a>
                <div class="invisible absolute left-0 top-full w-96 translate-y-1 pt-3 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-xl shadow-brand/10">
                        <div class="p-2">
                            @foreach($courseLinks as [$label, $href, $text, $icon])
                            <a href="{{ $href }}" class="flex items-start gap-3 rounded-xl p-3 transition hover:bg-surface">
                                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent-soft text-accent">
                                    <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-brand-deep">{{ $label }}</span>
                                    <span class="mt-0.5 block text-xs leading-snug text-muted">{{ $text }}</span>
                                </span>
                            </a>
                            @endforeach
                        </div>
                        <a href="/courses" class="flex items-center justify-between border-t border-slate-100 bg-surface px-5 py-3 text-sm font-semibold text-brand transition hover:text-accent">
                            All courses &amp; programs <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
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

            <div class="mt-3 grid grid-cols-2 gap-2">
                @if($studentIn)
                <a href="{{ route('student.dashboard') }}" class="btn btn-outline"><i data-lucide="graduation-cap" class="h-4 w-4"></i> My Courses</a>
                @else
                <a href="{{ route('student.login') }}" class="btn btn-outline"><i data-lucide="graduation-cap" class="h-4 w-4"></i> Student Login</a>
                @endif
                <a href="{{ route('employee.login') }}" class="btn btn-outline"><i data-lucide="briefcase" class="h-4 w-4"></i> Employee Login</a>
            </div>
            <a href="/get-a-quote" class="btn btn-primary mt-2">Get a Quote</a>
        </nav>
    </div>
</header>