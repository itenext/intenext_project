@php
    $hdDocs = \App\Support\Documentaries::all();
@endphp

@if($hdDocs->count())
    <style>
        /* Mobile and tablet: horizontal swipe row. Desktop: 4-column grid. */
        .hd-grid {
            display: flex;
            gap: 1rem;
            margin-top: 2.5rem;
            padding-bottom: .75rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .hd-grid::-webkit-scrollbar {
            display: none;
        }

        .hd-card {
            display: block;
            flex: 0 0 78%;
            overflow: hidden;
            border: 1px solid #e3e7f1;
            border-radius: 1.1rem;
            background: #fff;
            scroll-snap-align: start;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        @media (min-width: 640px) {
            .hd-card {
                flex-basis: 44%;
            }
        }

        @media (min-width: 1024px) {
            .hd-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                overflow: visible;
                padding-bottom: 0;
            }

            .hd-card {
                flex: none;
            }

            .hd-card:nth-child(n+5) {
                display: none;
            }
        }

        .hd-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(32, 39, 71, .16);
        }

        .hd-thumb {
            position: relative;
            display: block;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            background: #202747;
        }

        .hd-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .hd-card:hover .hd-thumb img {
            transform: scale(1.05);
        }

        .hd-play {
            position: absolute;
            top: 50%;
            left: 50%;
            display: flex;
            width: 3rem;
            height: 3rem;
            align-items: center;
            justify-content: center;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            background: rgba(32, 39, 71, .85);
            color: #fff;
        }

        .hd-body {
            display: block;
            padding: 1rem 1.1rem 1.2rem;
        }

        .hd-body strong {
            display: block;
            font-size: .98rem;
            font-weight: 800;
            line-height: 1.35;
            color: #202747;
        }

        .hd-body em {
            display: block;
            margin-top: .35rem;
            font-size: .78rem;
            font-style: normal;
            font-weight: 600;
            color: #5268b5;
        }

        .hd-more {
            margin-top: 2rem;
            text-align: center;
        }

        .hd-btn {
            display: inline-flex;
            align-items: center;
            padding: .8rem 1.6rem;
            border: 1px solid #30385f;
            border-radius: 9999px;
            background: #30385f;
            color: #fff;
            font-size: .9375rem;
            font-weight: 600;
            transition: all .2s ease;
        }

        .hd-btn:hover {
            background: #5268b5;
            border-color: #5268b5;
        }
    </style>

    <section class="section bg-surface">
        <div class="container-x">
            <div style="text-align:center;max-width:40rem;margin:0 auto">
                <p class="eyebrow">Documentaries</p>
                <h2 class="mt-3 text-3xl font-bold sm:text-4xl">Documentaries &amp; film production</h2>
                <p class="mt-4 text-base leading-relaxed text-muted">Watch documentaries and videos produced by Intenext
                    Solutions.</p>
            </div>

            <div class="hd-grid">
                @foreach($hdDocs->take(8) as $d)
                    <a class="hd-card reveal" href="{{ url('/documentaries') }}?play={{ $d['i'] }}"
                        aria-label="Watch: {{ $d['title'] }}">
                        <span class="hd-thumb">
                            <img src="https://i.ytimg.com/vi/{{ $d['id'] }}/hqdefault.jpg" alt="{{ $d['title'] }}"
                                loading="lazy">
                            <span class="hd-play" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </span>
                        </span>
                        <span class="hd-body">
                            <strong>{{ $d['title'] }}</strong>
                            @php $m = collect([$d['category'] ?? null, $d['year'] ?? null])->filter()->implode(' · '); @endphp
                            @if($m)<em>{{ $m }}</em>@endif
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="hd-more">
                <a href="{{ url('/documentaries') }}" class="hd-btn">View all documentaries</a>
            </div>
        </div>
    </section>
@endif