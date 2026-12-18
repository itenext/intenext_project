@if($trainingBatches->isNotEmpty())
    <style>
        .tb-section {
            position: relative;
            overflow: hidden;
            padding: 4.5rem 0 4rem;
            color: #fff;
            background:
                radial-gradient(60rem 28rem at 85% -10%, rgba(82, 104, 181, .45), transparent 60%),
                linear-gradient(rgba(255, 255, 255, .04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .04) 1px, transparent 1px),
                linear-gradient(135deg, #202747 0%, #30385f 60%, #3a4678 100%);
            background-size: auto, 44px 44px, 44px 44px, auto;
        }

        .tb-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
        }

        .tb-eyebrow {
            margin: 0;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #b9c3f0;
        }

        .tb-title {
            margin: .6rem 0 0;
            font-size: clamp(1.75rem, 3.2vw, 2.5rem);
            font-weight: 800;
            line-height: 1.15;
            color: #fff;
        }

        .tb-sub {
            margin: .75rem 0 0;
            max-width: 34rem;
            font-size: 1rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, .75);
        }

        .tb-controls {
            display: flex;
            gap: .6rem;
        }

        .tb-arrow {
            display: inline-flex;
            width: 2.75rem;
            height: 2.75rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 9999px;
            background: rgba(255, 255, 255, .1);
            color: #fff;
            cursor: pointer;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .tb-arrow:hover {
            background: #fff;
            color: #30385f;
        }

        .tb-arrow:active {
            transform: scale(.94);
        }

        .tb-row {
            display: flex;
            gap: 1.25rem;
            margin-top: 2.5rem;
            padding: .5rem .25rem 1.25rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .tb-row::-webkit-scrollbar {
            display: none;
        }

        @media (hover: hover) {
            .tb-row {
                cursor: grab;
            }
        }

        .tb-row.is-drag {
            cursor: grabbing;
            scroll-snap-type: none;
            scroll-behavior: auto;
            user-select: none;
        }

        .tb-card {
            position: relative;
            display: flex;
            flex: 0 0 min(20rem, 84%);
            flex-direction: column;
            padding: 1.4rem;
            overflow: hidden;
            scroll-snap-align: start;
            background: #fff;
            border-radius: 1.25rem;
            box-shadow: 0 14px 34px rgba(10, 14, 40, .28);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .tb-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 4px;
            background: linear-gradient(90deg, #5268b5, #30385f);
        }

        .tb-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(10, 14, 40, .38);
        }

        .tb-card:focus-visible {
            outline: 3px solid #b9c3f0;
            outline-offset: 3px;
        }

        .tb-top {
            display: flex;
            align-items: flex-start;
            gap: .9rem;
        }

        .tb-date {
            display: flex;
            flex: 0 0 4rem;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: .55rem 0;
            border-radius: .9rem;
            background: linear-gradient(160deg, #30385f, #202747);
            color: #fff;
            text-align: center;
            line-height: 1;
        }

        .tb-day {
            font-size: 1.6rem;
            font-weight: 800;
        }

        .tb-mon {
            margin-top: .25rem;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #b9c3f0;
        }

        .tb-yr {
            margin-top: .2rem;
            font-size: .65rem;
            color: rgba(255, 255, 255, .6);
        }

        .tb-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .18rem .6rem;
            border-radius: 9999px;
            font-size: .7rem;
            font-weight: 700;
        }

        .tb-badge::before {
            content: "";
            width: .4rem;
            height: .4rem;
            border-radius: 9999px;
            background: currentColor;
        }

        .tb-open {
            background: #e6f6ec;
            color: #1f7a3d;
        }

        .tb-running {
            background: #e8ecf8;
            color: #30385f;
        }

        .tb-full {
            background: #f1f2f6;
            color: #697386;
        }

        .tb-course {
            margin: .55rem 0 0;
            font-size: 1.1rem;
            font-weight: 700;
            line-height: 1.3;
            color: #202747;
        }

        .tb-name {
            margin: 1rem 0 0;
            font-size: .8125rem;
            font-weight: 600;
            color: #5268b5;
        }

        .tb-meta {
            margin: .6rem 0 0;
            padding: 0;
            list-style: none;
            font-size: .8125rem;
            color: #202435;
        }

        .tb-meta li {
            display: flex;
            gap: .5rem;
            padding: .3rem 0;
            border-bottom: 1px dashed #e3e7f1;
        }

        .tb-meta li:last-child {
            border-bottom: 0;
        }

        .tb-meta b {
            flex: 0 0 4rem;
            font-weight: 600;
            color: #697386;
        }

        .tb-seats {
            margin-top: .8rem;
        }

        .tb-seats-text {
            display: flex;
            justify-content: space-between;
            font-size: .75rem;
            font-weight: 600;
            color: #202435;
        }

        .tb-seats-bar {
            height: .4rem;
            margin-top: .35rem;
            overflow: hidden;
            border-radius: 9999px;
            background: #e8ecf8;
        }

        .tb-seats-bar span {
            display: block;
            height: 100%;
            border-radius: 9999px;
            background: linear-gradient(90deg, #5268b5, #30385f);
        }

        .tb-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-top: auto;
            padding-top: 1.1rem;
        }

        .tb-fee small {
            display: block;
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #697386;
        }

        .tb-fee strong {
            font-size: 1.2rem;
            font-weight: 800;
            color: #202747;
        }

        .tb-cta {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            margin-left: auto;
            padding: .55rem 1rem;
            border-radius: 9999px;
            background: #30385f;
            color: #fff;
            font-size: .8125rem;
            font-weight: 600;
            transition: background .2s ease, gap .2s ease;
        }

        .tb-card:hover .tb-cta {
            background: #5268b5;
            gap: .6rem;
        }

        .tb-progress {
            height: 4px;
            margin-top: .5rem;
            overflow: hidden;
            border-radius: 9999px;
            background: rgba(255, 255, 255, .18);
        }

        .tb-thumb {
            display: block;
            width: 30%;
            height: 100%;
            border-radius: 9999px;
            background: #fff;
            transition: margin-left .15s linear;
        }

        .tb-foot {
            margin-top: 1.75rem;
            text-align: center;
        }

        .tb-all {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .75rem 1.6rem;
            border: 1px solid rgba(255, 255, 255, .5);
            border-radius: 9999px;
            font-size: .9rem;
            font-weight: 600;
            color: #fff;
            transition: all .2s ease;
        }

        .tb-all:hover {
            background: #fff;
            color: #30385f;
        }

        .tb-static .tb-controls,
        .tb-static .tb-progress {
            display: none;
        }
    </style>

    <section class="tb-section" aria-labelledby="tb-title">
        <div class="container-x">
            <div class="tb-head">
                <div>
                    <p class="tb-eyebrow">Training Batches</p>
                    <h2 class="tb-title" id="tb-title">Upcoming Training Batches</h2>
                    <p class="tb-sub">See batch dates, timings and fees, then apply online.</p>
                </div>
                <div class="tb-controls">
                    <button type="button" class="tb-arrow tb-prev" aria-label="Previous batches">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 6l-6 6 6 6" />
                        </svg>
                    </button>
                    <button type="button" class="tb-arrow tb-next" aria-label="Next batches">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="tb-row" id="tb-row" role="region" aria-label="Training batches">
                @foreach($trainingBatches as $batch)
                    @php
                        $left = $batch->seats === null ? null : max(0, $batch->seats - $batch->admitted_count);
                        $fee = \App\Support\Money::inr($batch->effective_fee);
                        $statusClass = ['open' => 'tb-open', 'running' => 'tb-running', 'full' => 'tb-full'][$batch->status] ?? 'tb-full';
                        $filled = ($batch->seats && $batch->seats > 0) ? min(100, round(($batch->seats - $left) / $batch->seats * 100)) : 0;
                    @endphp
                    <a href="{{ $batch->course->url() }}" class="tb-card" draggable="false"
                        aria-label="{{ $batch->course->title }}, {{ $batch->name }}">
                        <div class="tb-top">
                            <div class="tb-date" aria-hidden="true">
                                @if($batch->start_date)
                                    <span class="tb-day">{{ $batch->start_date->format('d') }}</span>
                                    <span class="tb-mon">{{ $batch->start_date->format('M') }}</span>
                                    <span class="tb-yr">{{ $batch->start_date->format('Y') }}</span>
                                @else
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="18" rx="2" />
                                        <path d="M16 2v4M8 2v4M3 10h18" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <span
                                    class="tb-badge {{ $statusClass }}">{{ \App\Models\TrainingBatch::STATUSES[$batch->status] ?? ucfirst($batch->status) }}</span>
                                <h3 class="tb-course">{{ $batch->course->title }}</h3>
                            </div>
                        </div>

                        <p class="tb-name">{{ $batch->name }}</p>

                        <ul class="tb-meta">
                            @if($batch->start_date)
                                <li><b>{{ $batch->status === 'running' ? 'Started' : 'Starts' }}</b><span>{{ $batch->start_date->format('d M Y') }}</span>
                                </li>
                            @endif
                            @if($batch->end_date)
                                <li><b>Ends</b><span>{{ $batch->end_date->format('d M Y') }}</span></li>
                            @endif
                            @if(filled($batch->timing))
                                <li><b>Timing</b><span>{{ $batch->timing }}</span></li>
                            @endif
                        </ul>

                        @if($left !== null && $batch->status === 'open')
                            <div class="tb-seats">
                                <div class="tb-seats-text"><span>{{ $left }} of {{ $batch->seats }} seats left</span></div>
                                <div class="tb-seats-bar"><span style="width: {{ $filled }}%"></span></div>
                            </div>
                        @endif

                        <div class="tb-bottom">
                            @if($fee)
                                <div class="tb-fee"><small>Fee</small><strong>{{ $fee }}</strong></div>
                            @endif
                            <span class="tb-cta">
                                View course
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="tb-progress" aria-hidden="true"><span class="tb-thumb" id="tb-thumb"></span></div>

            <div class="tb-foot">
                <a href="/courses/training" class="tb-all">
                    View all training courses
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var row = document.getElementById('tb-row');
            if (!row) return;
            var section = row.closest('.tb-section');
            var thumb = document.getElementById('tb-thumb');
            var prev = section.querySelector('.tb-prev');
            var next = section.querySelector('.tb-next');

            var scrollable = function () { return row.scrollWidth - row.clientWidth > 4; };
            var step = function () {
                var card = row.querySelector('.tb-card');
                return card ? card.offsetWidth + 20 : 300;
            };

            function update() {
                section.classList.toggle('tb-static', !scrollable());
                if (!scrollable()) return;
                var ratio = row.clientWidth / row.scrollWidth;
                thumb.style.width = Math.max(ratio * 100, 12) + '%';
                var max = row.scrollWidth - row.clientWidth;
                var travel = 100 - parseFloat(thumb.style.width);
                thumb.style.marginLeft = (max > 0 ? (row.scrollLeft / max) * travel : 0) + '%';
            }

            row.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            update();

            if (prev) prev.addEventListener('click', function () { row.scrollBy({ left: -step(), behavior: 'smooth' }); stop(); });
            if (next) next.addEventListener('click', function () { row.scrollBy({ left: step(), behavior: 'smooth' }); stop(); });

            /* Drag to scroll with a mouse (touch already swipes natively). */
            var down = false, startX = 0, startLeft = 0, moved = 0;
            row.addEventListener('dragstart', function (e) { e.preventDefault(); });
            row.addEventListener('pointerdown', function (e) {
                if (e.pointerType !== 'mouse' || e.button !== 0) return;
                down = true; startX = e.clientX; startLeft = row.scrollLeft; moved = 0;
                row.classList.add('is-drag');
            });
            window.addEventListener('pointermove', function (e) {
                if (!down) return;
                var dx = e.clientX - startX;
                moved = Math.max(moved, Math.abs(dx));
                row.scrollLeft = startLeft - dx;
            });
            function endDrag() { if (!down) return; down = false; row.classList.remove('is-drag'); }
            window.addEventListener('pointerup', endDrag);
            window.addEventListener('pointercancel', endDrag);
            row.addEventListener('click', function (e) {
                if (moved > 6) { e.preventDefault(); e.stopPropagation(); }
                moved = 0;
            }, true);

            /* Gentle auto-advance on desktop only; stops on hover, focus or reduced-motion. */
            var canAuto = window.matchMedia('(hover: hover)').matches &&
                !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var timer = null;

            function tick() {
                if (!scrollable()) return;
                var max = row.scrollWidth - row.clientWidth;
                if (row.scrollLeft >= max - 4) {
                    row.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    row.scrollBy({ left: step(), behavior: 'smooth' });
                }
            }
            function start() { if (!canAuto || timer) return; timer = setInterval(tick, 4500); }
            function stop() { clearInterval(timer); timer = null; }

            section.addEventListener('mouseenter', stop);
            section.addEventListener('mouseleave', start);
            section.addEventListener('focusin', stop);
            section.addEventListener('focusout', start);
            document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });
            start();
        })();
    </script>
@endif