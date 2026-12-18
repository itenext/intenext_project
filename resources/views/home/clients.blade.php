@php
    // Home page shows only clients that have a logo.
    $logoClients = $clients->filter(fn($client) => filled($client->logo))->values();

    $clientsUrl = url('/clients');

    // The client's own website if it is a proper http(s) address, otherwise null.
    $clientSite = fn($client) => (filled($client->website_url)
        && \Illuminate\Support\Str::startsWith($client->website_url, ['http://', 'https://']))
        ? $client->website_url
        : null;
@endphp

@if($logoClients->isNotEmpty())
    <style>
        .cl-tile {
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        a.cl-tile:hover {
            transform: translateY(-2px);
            border-color: #5268b5;
            box-shadow: 0 8px 20px rgba(48, 56, 95, .12);
        }

        a.cl-tile:focus-visible {
            outline: 2px solid #5268b5;
            outline-offset: 2px;
        }

        .cl-btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .8rem 1.75rem;
            border: 1px solid #30385f;
            border-radius: 9999px;
            font-size: .9375rem;
            font-weight: 600;
            color: #30385f;
            transition: all .2s ease;
        }

        .cl-btn:hover {
            background: #30385f;
            color: #fff;
        }
    </style>
    <section class="section">
        <div class="container-x">
            <x-ui.section-heading eyebrow="Our Clients" title="Organisations that trust us" />

            <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @foreach($logoClients as $client)
                    @php $site = $clientSite($client); @endphp
                    <a href="{{ $site ?? $clientsUrl }}" @if($site) target="_blank" rel="noopener noreferrer" @endif
                        aria-label="{{ $client->name }}{{ $site ? ' (opens in a new tab)' : '' }}"
                        class="cl-tile reveal flex h-24 items-center justify-center rounded-2xl border border-slate-200/70 bg-white p-4">
                        <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" loading="lazy"
                            class="max-h-14 w-auto max-w-full object-contain">
                    </a>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ $clientsUrl }}" class="cl-btn">
                    View All Clients
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endif
<!-- @if($clients->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Our Clients" title="Organisations that trust us" />

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach($clients as $client)
            <div class="reveal flex h-24 items-center justify-center rounded-2xl border border-slate-200/70 bg-white p-4">
                @if($client->logo)
                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"
                    loading="lazy" class="max-h-14 w-auto max-w-full object-contain">
                @else
                <span class="text-center text-sm font-semibold text-brand">{{ $client->name }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif -->