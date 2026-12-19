@extends('layouts.app')

@section('title', 'Documentaries & Film Production | Intenext Solutions, Patna')
@section('meta_description', 'Documentaries and videos produced by Intenext Solutions, Patna, for government departments, panchayats and organisations.')

@section('content')
    @php
        $docs = \App\Support\Documentaries::all();
        $categories = $docs->pluck('category')->filter()->unique()->values();
    @endphp

    <style>
        .dc-head {
            padding: 3.5rem 0;
            background: linear-gradient(135deg, #202747, #30385f);
            color: #fff;
            text-align: center;
        }

        .dc-head h1 {
            margin: .6rem 0 0;
            font-size: clamp(1.9rem, 4vw, 2.9rem);
            font-weight: 800;
            color: #fff;
        }

        .dc-head p {
            margin: .7rem auto 0;
            max-width: 40rem;
            color: #b9c3f0;
            line-height: 1.6;
        }

        /* Category chips: one swipeable line on mobile, wrapped and centred on larger screens */
        .dc-filters {
            display: flex;
            flex-wrap: nowrap;
            justify-content: flex-start;
            gap: .5rem;
            margin: 0 0 1.5rem;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }

        .dc-filters::-webkit-scrollbar {
            display: none;
        }

        .dc-chip {
            flex: 0 0 auto;
            padding: .45rem 1.1rem;
            border: 1px solid #d7dcea;
            border-radius: 9999px;
            background: #fff;
            font-size: .8125rem;
            font-weight: 700;
            color: #30385f;
            white-space: nowrap;
            cursor: pointer;
            transition: all .2s ease;
        }

        .dc-chip:hover,
        .dc-chip.is-on {
            background: #30385f;
            border-color: #30385f;
            color: #fff;
        }

        @media (min-width: 640px) {
            .dc-filters {
                flex-wrap: wrap;
                justify-content: center;
                overflow: visible;
                margin-bottom: 2rem;
            }
        }

        /* Videos: horizontal swipe row on mobile, grid from 640px up */
        .dc-grid {
            display: flex;
            gap: 1rem;
            padding-bottom: .75rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .dc-grid::-webkit-scrollbar {
            display: none;
        }

        .dc-card {
            display: block;
            flex: 0 0 80%;
            padding: 0;
            overflow: hidden;
            border: 1px solid #e3e7f1;
            border-radius: 1.1rem;
            background: #fff;
            text-align: left;
            cursor: pointer;
            scroll-snap-align: start;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        @media (min-width: 640px) {
            .dc-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1.25rem;
                padding-bottom: 0;
                overflow: visible;
            }

            .dc-card {
                flex: none;
                width: 100%;
            }
        }

        @media (min-width: 1024px) {
            .dc-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .dc-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(32, 39, 71, .16);
        }

        .dc-card:focus-visible {
            outline: 3px solid #5268b5;
            outline-offset: 3px;
        }

        .dc-card[hidden] {
            display: none;
        }

        .dc-thumb {
            position: relative;
            aspect-ratio: 16 / 9;
            background: #202747;
            overflow: hidden;
        }

        .dc-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .dc-card:hover .dc-thumb img {
            transform: scale(1.05);
        }

        .dc-play {
            position: absolute;
            top: 50%;
            left: 50%;
            display: flex;
            width: 3.5rem;
            height: 3.5rem;
            align-items: center;
            justify-content: center;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            background: rgba(32, 39, 71, .85);
            color: #fff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .35);
            transition: background .2s ease, transform .2s ease;
        }

        .dc-card:hover .dc-play {
            background: #5268b5;
            transform: translate(-50%, -50%) scale(1.08);
        }

        .dc-cat {
            position: absolute;
            top: .7rem;
            left: .7rem;
            padding: .2rem .7rem;
            border-radius: 9999px;
            background: rgba(32, 39, 71, .85);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #fff;
        }

        .dc-body {
            padding: 1.1rem 1.2rem 1.3rem;
        }

        .dc-body h3 {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 800;
            line-height: 1.35;
            color: #202747;
        }

        .dc-meta {
            margin: .4rem 0 0;
            font-size: .8125rem;
            font-weight: 600;
            color: #5268b5;
        }

        .dc-sum {
            margin: .5rem 0 0;
            font-size: .875rem;
            line-height: 1.55;
            color: #697386;
        }

        .dc-empty {
            max-width: 34rem;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
            border: 1px dashed #c9d0e6;
            border-radius: 1.2rem;
            background: #f5f7fb;
            text-align: center;
            color: #697386;
        }

        /* Closing call-to-action (film-strip design) */
        .dc-cta {
            padding: 4rem 0;
            background: #f5f7fb;
        }

        .dc-cta-box {
            position: relative;
            display: grid;
            gap: 2rem;
            align-items: center;
            overflow: hidden;
            padding: 3.25rem 1.5rem 3rem;
            border-radius: 1.75rem;
            color: #fff;
            background:
                radial-gradient(28rem 14rem at 95% 10%, rgba(224, 64, 143, .28), transparent 60%),
                radial-gradient(26rem 14rem at 0% 100%, rgba(82, 104, 181, .45), transparent 60%),
                linear-gradient(135deg, #1d1642 0%, #30385f 100%);
            box-shadow: 0 24px 48px rgba(32, 39, 71, .28);
        }

        .dc-cta-box::before,
        .dc-cta-box::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            height: 10px;
            background: repeating-linear-gradient(90deg, rgba(255, 255, 255, .22) 0 12px, transparent 12px 26px);
        }

        .dc-cta-box::before {
            top: 14px;
        }

        .dc-cta-box::after {
            bottom: 14px;
        }

        @media (min-width: 900px) {
            .dc-cta-box {
                grid-template-columns: 1.4fr .6fr;
                padding: 4rem 3.5rem;
                gap: 3rem;
            }
        }

        .dc-cta-eb {
            margin: 0;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #8fe3c8;
        }

        .dc-cta-box h2 {
            margin: .7rem 0 0;
            font-size: clamp(1.6rem, 3.2vw, 2.4rem);
            font-weight: 800;
            line-height: 1.15;
            color: #fff;
        }

        .dc-cta-box p.dc-cta-t {
            margin: 1rem 0 0;
            max-width: 34rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, .85);
        }

        .dc-cta-act {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin-top: 1.6rem;
        }

        .dc-btn {
            display: inline-flex;
            align-items: center;
            padding: .8rem 1.6rem;
            border: 1px solid #fff;
            border-radius: 9999px;
            background: #fff;
            color: #30385f;
            font-size: .9375rem;
            font-weight: 600;
            transition: all .2s ease;
        }

        .dc-btn:hover {
            background: #e8ecf8;
            border-color: #e8ecf8;
        }

        .dc-btn-ghost {
            background: transparent;
            color: #fff;
            border-color: rgba(255, 255, 255, .55);
        }

        .dc-btn-ghost:hover {
            background: #fff;
            border-color: #fff;
            color: #30385f;
        }

        .dc-reel {
            position: relative;
            display: flex;
            width: 8rem;
            height: 8rem;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, .25);
            box-shadow: 0 0 0 .9rem rgba(255, 255, 255, .05), 0 0 0 1.8rem rgba(255, 255, 255, .03);
        }

        .dc-reel::before {
            content: "";
            position: absolute;
            inset: .55rem;
            border-radius: 50%;
            border: 2px dashed rgba(255, 255, 255, .35);
            animation: dc-spin 24s linear infinite;
        }

        .dc-reel span {
            position: relative;
            display: flex;
            width: 3.6rem;
            height: 3.6rem;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e0408f;
            color: #fff;
            box-shadow: 0 10px 24px rgba(224, 64, 143, .45);
        }

        @media (min-width: 900px) {
            .dc-reel {
                width: 11rem;
                height: 11rem;
            }

            .dc-reel span {
                width: 4.6rem;
                height: 4.6rem;
            }
        }

        @keyframes dc-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dc-reel::before {
                animation: none;
            }
        }

        /* Video popup */
        .dc-lb {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(10, 14, 40, .93);
        }

        .dc-lb.is-open {
            display: flex;
        }

        .dc-lb-in {
            width: 100%;
            max-width: 62rem;
        }

        .dc-frame {
            position: relative;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: .9rem;
            background: #000;
        }

        .dc-frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .dc-lb-t {
            margin: .9rem 0 0;
            font-size: 1rem;
            font-weight: 700;
            text-align: center;
            color: #fff;
        }

        .dc-x {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: inline-flex;
            width: 2.75rem;
            height: 2.75rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            font-size: 1.5rem;
            line-height: 1;
            color: #fff;
            cursor: pointer;
        }

        .dc-x:hover {
            background: #fff;
            color: #30385f;
        }
    </style>

    <section class="dc-head">
        <div class="container-x">
            <h1>Documentaries &amp; Film Production</h1>
            <p>Documentaries and videos produced by Intenext Solutions for government departments, panchayats and
                organisations.</p>
        </div>
    </section>

    <section class="section">
        <div class="container-x">
            @if($docs->count())
                @if($categories->count() > 1)
                    <div class="dc-filters" role="group" aria-label="Filter by category">
                        <button type="button" class="dc-chip is-on" data-cat="">All</button>
                        @foreach($categories as $c)
                            <button type="button" class="dc-chip" data-cat="{{ $c }}">{{ $c }}</button>
                        @endforeach
                    </div>
                @endif

                <div class="dc-grid" id="dc-grid">
                    @foreach($docs as $d)
                        <button type="button" class="dc-card reveal" data-i="{{ $d['i'] }}" data-id="{{ $d['id'] }}"
                            data-title="{{ $d['title'] }}" data-cat="{{ $d['category'] ?? '' }}"
                            aria-label="Play: {{ $d['title'] }}">
                            <span class="dc-thumb" style="display:block">
                                <img src="https://i.ytimg.com/vi/{{ $d['id'] }}/hqdefault.jpg" alt="{{ $d['title'] }}"
                                    loading="lazy">
                                @if(filled($d['category'] ?? ''))<span class="dc-cat">{{ $d['category'] }}</span>@endif
                                <span class="dc-play" aria-hidden="true">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </span>
                            </span>
                            <span class="dc-body" style="display:block">
                                <h3>{{ $d['title'] }}</h3>
                                @php $meta = collect([$d['client'] ?? null, $d['year'] ?? null])->filter()->implode(' · '); @endphp
                                @if($meta)<span class="dc-meta" style="display:block">{{ $meta }}</span>@endif
                                @if(filled($d['summary'] ?? ''))<span class="dc-sum"
                                style="display:block">{{ $d['summary'] }}</span>@endif
                            </span>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="dc-empty">
                    <strong style="color:#202747">Documentaries will be added soon.</strong>
                    <p style="margin:.6rem 0 0">Please check back shortly, or contact us to know more about our documentary and
                        video production work.</p>
                </div>
            @endif
        </div>
    </section>

    <section class="dc-cta">
        <div class="container-x">
            <div class="dc-cta-box reveal">
                <div>
                    <p class="dc-cta-eb">Documentary &amp; film production</p>
                    <h2>Need a documentary or video for your organisation?</h2>
                    <p class="dc-cta-t">Tell us about your project and we will get back to you.</p>
                    <div class="dc-cta-act">
                        <a href="/contact" class="dc-btn">Contact us</a>
                        <a href="/get-a-quote" class="dc-btn dc-btn-ghost">Get a quote</a>
                    </div>
                </div>
                <div class="dc-reel" aria-hidden="true">
                    <span>
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <div class="dc-lb" id="dc-lb" role="dialog" aria-modal="true" aria-label="Video player">
        <button type="button" class="dc-x" aria-label="Close">&times;</button>
        <div class="dc-lb-in">
            <div class="dc-frame" id="dc-frame"></div>
            <p class="dc-lb-t" id="dc-lb-t"></p>
        </div>
    </div>

    <script>
        (function () {
            var cards = [].slice.call(document.querySelectorAll('.dc-card'));
            var lb = document.getElementById('dc-lb');
            if (!lb) return;
            var frame = document.getElementById('dc-frame');
            var ttl = document.getElementById('dc-lb-t');
            var opener = null;

            function play(card) {
                opener = card;
                frame.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + card.getAttribute('data-id') +
                    '?autoplay=1&rel=0" title="' + (card.getAttribute('data-title') || '').replace(/"/g, '&quot;') +
                    '" allow="accelerometer; autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
                ttl.textContent = card.getAttribute('data-title') || '';
                lb.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }
            function close() {
                lb.classList.remove('is-open');
                frame.innerHTML = '';
                document.body.style.overflow = '';
                if (opener) opener.focus();
            }

            cards.forEach(function (c) { c.addEventListener('click', function () { play(c); }); });
            lb.querySelector('.dc-x').addEventListener('click', close);
            lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && lb.classList.contains('is-open')) close(); });

            var chips = [].slice.call(document.querySelectorAll('.dc-chip'));
            var grid = document.getElementById('dc-grid');
            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    var cat = chip.getAttribute('data-cat');
                    chips.forEach(function (x) { x.classList.toggle('is-on', x === chip); });
                    cards.forEach(function (c) { c.hidden = !!cat && c.getAttribute('data-cat') !== cat; });
                    if (grid) grid.scrollLeft = 0;
                });
            });

            // Home page link: /documentaries?play=0
            var p = new URLSearchParams(location.search).get('play');
            if (p !== null) {
                var target = cards.filter(function (c) { return c.getAttribute('data-i') === p; })[0];
                if (target) play(target);
            }
        })();
    </script>
@endsection