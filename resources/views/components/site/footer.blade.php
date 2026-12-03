@php
$services = config('intenext.services');
$social = array_filter(config('intenext.social'));
@endphp

<footer class="bg-brand-deep text-white/80">
    <div class="container-x grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-4">

        <div>
            <a href="{{ url('/') }}" class="inline-flex rounded-2xl bg-white p-2" aria-label="{{ config('intenext.name') }} home">
                <img src="{{ asset('images/logo/intenext-logo.webp') }}" alt="{{ config('intenext.name') }} logo"
                    width="72" height="72" loading="lazy" class="h-16 w-16 object-contain">
            </a>
            <p class="mt-5 text-sm leading-relaxed">
                {{ config('intenext.name') }} is a software development, IT solutions and digital marketing company in Patna, Bihar, serving businesses, institutions and organisations since {{ config('intenext.established') }}.
            </p>
            <p class="mt-4 text-sm font-semibold text-white">{{ config('intenext.statement') }}</p>
            <div class="mt-6">
                <p class="text-sm font-semibold text-white">Newsletter</p>
                <x-site.newsletter-form class="mt-3" />
            </div>

            @if($social)
            <ul class="mt-5 flex flex-wrap gap-2">
                @foreach($social as $name => $url)
                <li>
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                        class="rounded-full border border-white/20 px-3 py-1.5 text-xs font-medium transition hover:bg-white hover:text-brand">{{ $name }}</a>
                </li>
                @endforeach
            </ul>
            @endif
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Quick Links</h3>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach([['About Us','/about'],['Industries','/industries'],['Portfolio','/portfolio'],['Our Brands & Initiatives','/brands'],['Our Clients','/clients'],['Testimonials','/testimonials'],['Our Team','/team'],['Blog & Insights','/blog'],['Careers','/careers'],['Events','/events'],['Contact Us','/contact']] as [$label, $href])
                <li><a href="{{ $href }}" class="transition hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Services</h3>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach($services as $service)
                <li><a href="/services/{{ $service['slug'] }}" class="transition hover:text-white">{{ $service['name'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Contact</h3>
            <ul class="mt-5 space-y-4 text-sm">
                <li class="flex gap-3">
                    <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-white"></i>
                    <span>{{ config('intenext.address') }}</span>
                </li>
                @if(config('intenext.phone'))
                <li class="flex gap-3">
                    <i data-lucide="phone" class="mt-0.5 h-4 w-4 shrink-0 text-white"></i>
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', config('intenext.phone')) }}" class="transition hover:text-white">{{ config('intenext.phone') }}</a>
                </li>
                @endif
                @if(config('intenext.email'))
                <li class="flex gap-3">
                    <i data-lucide="mail" class="mt-0.5 h-4 w-4 shrink-0 text-white"></i>
                    <a href="mailto:{{ config('intenext.email') }}" class="break-all transition hover:text-white">{{ config('intenext.email') }}</a>
                </li>
                @endif
            </ul>
            <a href="/get-a-quote" class="btn btn-light mt-6">Get a Free Consultation</a>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-3 py-6 text-xs sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ config('intenext.name') }}. All rights reserved.</p>
            <ul class="flex gap-5">
                <li><a href="/privacy-policy" class="transition hover:text-white">Privacy Policy</a></li>
                <li><a href="/terms-and-conditions" class="transition hover:text-white">Terms &amp; Conditions</a></li>
            </ul>
        </div>
    </div>
</footer>