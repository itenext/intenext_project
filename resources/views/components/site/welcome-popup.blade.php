@php
$popup = \App\Support\PopupSettings::all();

// Not shown on these pages: the visitor is already busy with something else.
$skip = ! $popup['enabled']
|| request()->route() === null
|| request()->routeIs(
'courses.*', 'student.*', 'admin.*', 'certificates.*',
'privacy', 'terms', 'employee.login',
'contact', 'contact.store', 'quote', 'quote.store'
);
@endphp

@unless($skip)
@php
try {
$popupCourses = \App\Models\Course::ofType('certification')->published()
->orderByDesc('is_featured')->ordered()->limit(4)->get();
} catch (\Throwable $e) {
$popupCourses = collect();
}

$svg = [
'award' => '
<circle cx="12" cy="8" r="6" />
<path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />',
'school' => '
<path d="m4 6 8-4 8 4" />
<path d="m18 10 4 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8l4-2" />
<path d="M14 22v-4a2 2 0 0 0-2-2a2 2 0 0 0-2 2v4" />
<path d="M18 5v17" />
<path d="M6 5v17" />
<circle cx="12" cy="9" r="2" />',
'building' => '
<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
<path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2" />
<path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2" />
<path d="M10 6h4" />
<path d="M10 10h4" />
<path d="M10 14h4" />
<path d="M10 18h4" />',
'clock' => '
<circle cx="12" cy="12" r="10" />
<polyline points="12 6 12 12 16 14" />',
'arrow' => '
<path d="M5 12h14" />
<path d="m12 5 7 7-7 7" />',
'x' => '
<path d="M18 6 6 18" />
<path d="m6 6 12 12" />',
];

$categories = [
['Certification Programs', 'Learn online, pass the assessment and earn a certificate that can be verified online.', '/courses/certification', 'award', 'Online'],
['Professional Training', 'Classroom training with practical projects at our training center.', '/courses/training', 'school', 'Offline classroom'],
['College Workshops', 'Technical workshops and bootcamps for colleges and universities.', '/courses/workshops', 'building', 'At your campus'],
];

$auto = $popup['autoclose'];
@endphp

<style>
    .icp {
        position: fixed;
        inset: 0;
        z-index: 80;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        font-family: inherit;
        background: rgb(15 20 45 / 0.62);
        -webkit-backdrop-filter: blur(4px);
        backdrop-filter: blur(4px);
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .icp[hidden] {
        display: none;
    }

    .icp.icp-show {
        opacity: 1;
    }

    body.icp-open .icb {
        display: none;
    }

    .icp-card {
        position: relative;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        width: min(52rem, 100%);
        max-height: calc(100dvh - 2rem);
        border-radius: 1.5rem;
        background: #fff;
        box-shadow: 0 40px 90px -30px rgb(0 0 0 / 0.65);
        transform: translateY(14px) scale(0.97);
        transition: transform 0.28s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    .icp-show .icp-card {
        transform: none;
    }

    .icp-head {
        position: relative;
        padding: 1.6rem 1.75rem 1.5rem;
        color: #fff;
        background:
            linear-gradient(rgb(255 255 255 / 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgb(255 255 255 / 0.06) 1px, transparent 1px),
            linear-gradient(135deg, #202747 0%, #30385f 55%, #5268b5 130%);
        background-size: 40px 40px, 40px 40px, 100% 100%;
    }

    .icp-brand {
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .icp-logo {
        display: grid;
        place-items: center;
        width: 2.4rem;
        height: 2.4rem;
        border-radius: 9999px;
        background: #fff;
    }

    .icp-logo img {
        width: 1.7rem;
        height: 1.7rem;
        object-fit: contain;
    }

    .icp-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: rgb(255 255 255 / 0.75);
    }

    .icp-title {
        margin: 0.9rem 0 0;
        font-family: var(--font-display, inherit);
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1.15;
    }

    .icp-sub {
        margin: 0.45rem 0 0;
        font-size: 0.92rem;
        color: rgb(255 255 255 / 0.8);
    }

    .icp-close {
        position: absolute;
        top: 0.9rem;
        right: 0.9rem;
        display: grid;
        place-items: center;
        width: 2.2rem;
        height: 2.2rem;
        border: 0;
        border-radius: 9999px;
        color: #fff;
        cursor: pointer;
        background: rgb(255 255 255 / 0.14);
    }

    .icp-close:hover {
        background: rgb(255 255 255 / 0.26);
    }

    .icp-close:focus-visible,
    .icp-btn:focus-visible,
    .icp-later:focus-visible,
    .icp-cat:focus-visible,
    .icp-course:focus-visible {
        outline: 3px solid #5268b5;
        outline-offset: 2px;
    }

    .icp svg {
        width: 1.1rem;
        height: 1.1rem;
        flex: none;
    }

    .icp-body {
        overflow-y: auto;
        padding: 1.4rem 1.75rem 0.4rem;
        overscroll-behavior: contain;
    }

    .icp-cats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .icp-cat {
        display: flex;
        flex-direction: column;
        padding: 1rem;
        text-decoration: none;
        color: #202435;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        background: #fff;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }

    .icp-cat:hover {
        border-color: #5268b5;
        box-shadow: 0 14px 28px -16px rgb(48 56 95 / 0.45);
        transform: translateY(-2px);
    }

    .icp-cat-icon {
        display: grid;
        place-items: center;
        width: 2.6rem;
        height: 2.6rem;
        border-radius: 0.8rem;
        color: #30385f;
        background: #e8ecf8;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .icp-cat-icon svg {
        width: 1.35rem;
        height: 1.35rem;
    }

    .icp-cat:hover .icp-cat-icon {
        color: #fff;
        background: #30385f;
    }

    .icp-tag {
        align-self: flex-start;
        margin-top: 0.8rem;
        padding: 0.15rem 0.6rem;
        border-radius: 9999px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #697386;
        background: #f5f7fb;
    }

    .icp-cat-title {
        margin: 0.5rem 0 0;
        font-size: 1rem;
        font-weight: 700;
        color: #202747;
    }

    .icp-cat-text {
        margin: 0.35rem 0 0;
        font-size: 0.82rem;
        line-height: 1.5;
        color: #697386;
    }

    .icp-more {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-top: auto;
        padding-top: 0.8rem;
        font-size: 0.82rem;
        font-weight: 700;
        color: #30385f;
    }

    .icp-more svg {
        width: 0.95rem;
        height: 0.95rem;
        transition: transform 0.18s ease;
    }

    .icp-cat:hover .icp-more svg {
        transform: translateX(3px);
    }

    .icp-sec {
        margin: 1.4rem 0 0.7rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #5268b5;
    }

    .icp-courses {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.6rem;
    }

    .icp-course {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.65rem 0.8rem;
        text-decoration: none;
        color: #202435;
        border: 1px solid #e2e8f0;
        border-radius: 0.9rem;
        background: #f5f7fb;
        transition: border-color 0.18s ease, background 0.18s ease;
    }

    .icp-course:hover {
        border-color: #5268b5;
        background: #fff;
    }

    .icp-course-ico {
        display: grid;
        place-items: center;
        width: 2.1rem;
        height: 2.1rem;
        flex: none;
        border-radius: 9999px;
        color: #5268b5;
        background: #e8ecf8;
    }

    .icp-course-main {
        min-width: 0;
        flex: 1;
    }

    .icp-course-name {
        display: block;
        overflow: hidden;
        font-size: 0.86rem;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #202747;
    }

    .icp-course-meta {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        margin-top: 0.1rem;
        font-size: 0.72rem;
        color: #697386;
    }

    .icp-course-meta svg {
        width: 0.8rem;
        height: 0.8rem;
    }

    .icp-fee {
        flex: none;
        font-family: var(--font-display, inherit);
        font-size: 0.92rem;
        font-weight: 800;
        color: #202747;
    }

    .icp-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.8rem;
        padding: 1.2rem 1.75rem 1.5rem;
    }

    .icp-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.4rem;
        border-radius: 9999px;
        font-size: 0.9rem;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        background: #30385f;
        box-shadow: 0 12px 24px -12px rgb(48 56 95 / 0.7);
        transition: background 0.18s ease, transform 0.18s ease;
    }

    .icp-btn:hover {
        background: #202747;
        transform: translateY(-1px);
    }

    .icp-later {
        padding: 0.5rem 0.3rem;
        border: 0;
        font: inherit;
        font-size: 0.86rem;
        font-weight: 600;
        color: #697386;
        background: none;
        cursor: pointer;
    }

    .icp-later:hover {
        color: #30385f;
        text-decoration: underline;
    }

    .icp-bar {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: rgb(48 56 95 / 0.1);
        transition: opacity 0.2s ease;
    }

    .icp-bar i {
        display: block;
        height: 100%;
        width: 100%;
        transform-origin: left;
        background: #5268b5;
        animation: icp-bar var(--icp-auto, 12s) linear forwards;
    }

    .icp-engaged .icp-bar {
        opacity: 0;
    }

    @keyframes icp-bar {
        from {
            transform: scaleX(1);
        }

        to {
            transform: scaleX(0);
        }
    }

    /* Phones: the popup rises from the bottom as a sheet and never fills the whole screen. */
    @media (max-width: 639px) {
        .icp {
            align-items: flex-end;
            padding: 0;
        }

        .icp-card {
            width: 100%;
            max-height: 86dvh;
            border-radius: 1.25rem 1.25rem 0 0;
            transform: translateY(100%);
        }

        .icp-head {
            padding: 1.25rem 1.25rem 1.1rem;
        }

        .icp-title {
            font-size: 1.35rem;
        }

        .icp-body {
            padding: 1.1rem 1.25rem 0.2rem;
        }

        .icp-cats {
            grid-template-columns: 1fr;
            gap: 0.6rem;
        }

        .icp-cat {
            display: grid;
            grid-template-columns: auto 1fr;
            column-gap: 0.8rem;
            align-items: center;
            padding: 0.8rem;
        }

        .icp-cat-icon {
            grid-row: span 3;
        }

        .icp-tag {
            margin-top: 0;
        }

        .icp-cat-title {
            margin-top: 0.25rem;
        }

        .icp-more {
            display: none;
        }

        .icp-courses {
            grid-template-columns: 1fr;
        }

        .icp-foot {
            padding: 1rem 1.25rem 1.25rem;
        }

        .icp-btn {
            flex: 1;
            justify-content: center;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .icp,
        .icp-card,
        .icp-cat,
        .icp-btn {
            transition: none;
        }

        .icp-bar {
            display: none;
        }
    }

    @media print {
        .icp {
            display: none;
        }
    }
</style>

<div id="icp" class="icp" hidden role="dialog" aria-modal="true" aria-labelledby="icp-title"
    data-delay="{{ $popup['delay'] }}"
    data-autoclose="{{ $auto }}"
    data-cooldown="{{ $popup['cooldown'] }}"
    style="--icp-auto: {{ $auto }}s">

    <div class="icp-card">
        <header class="icp-head">
            <div class="icp-brand">
                <span class="icp-logo"><img src="{{ asset('images/logo/intenext-logo.webp') }}" alt="" width="28" height="28"></span>
                <span class="icp-eyebrow">Courses &amp; Programs</span>
            </div>
            <h2 id="icp-title" class="icp-title">Build your career with Intenext</h2>
            <p class="icp-sub">Technology training for students, professionals and institutions.</p>

            <button type="button" class="icp-close" data-icp-close aria-label="Close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg['x'] !!}</svg>
            </button>
        </header>

        <div class="icp-body">
            <div class="icp-cats">
                @foreach($categories as [$title, $text, $href, $icon, $tag])
                <a href="{{ $href }}" class="icp-cat">
                    <span class="icp-cat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg[$icon] !!}</svg>
                    </span>
                    <span class="icp-tag">{{ $tag }}</span>
                    <h3 class="icp-cat-title">{{ $title }}</h3>
                    <p class="icp-cat-text">{{ $text }}</p>
                    <span class="icp-more">Explore
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg['arrow'] !!}</svg>
                    </span>
                </a>
                @endforeach
            </div>

            @if($popupCourses->isNotEmpty())
            <p class="icp-sec">Popular certification programs</p>
            <div class="icp-courses">
                @foreach($popupCourses as $course)
                <a href="{{ $course->url() }}" class="icp-course">
                    <span class="icp-course-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg['award'] !!}</svg>
                    </span>
                    <span class="icp-course-main">
                        <span class="icp-course-name">{{ $course->title }}</span>
                        @if($course->duration)
                        <span class="icp-course-meta">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg['clock'] !!}</svg>
                            {{ $course->duration }}
                        </span>
                        @endif
                    </span>
                    @if($course->fee_label)
                    <span class="icp-fee">{{ $course->fee_label }}</span>
                    @endif
                </a>
                @endforeach
            </div>
            @endif
        </div>

        <footer class="icp-foot">
            <a href="/courses" class="icp-btn">Explore All Courses
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg['arrow'] !!}</svg>
            </a>
            <button type="button" class="icp-later" data-icp-close>Maybe later</button>
        </footer>

        @if($auto > 0)
        <div class="icp-bar" aria-hidden="true"><i></i></div>
        @endif
    </div>
</div>

<script>
    (function() {
        var root = document.getElementById("icp");
        if (!root) return;

        var delay = (parseInt(root.dataset.delay, 10) || 0) * 1000;
        var auto = (parseInt(root.dataset.autoclose, 10) || 0) * 1000;
        var cooldown = (parseInt(root.dataset.cooldown, 10) || 0) * 3600 * 1000;
        var KEY = "icp_last";
        var preview = /[?&]popup=preview/.test(location.search); // lets you test without waiting for the cooldown

        function recentlySeen() {
            if (preview || !cooldown) return false;
            var now = Date.now();
            try {
                var a = parseInt(localStorage.getItem(KEY), 10) || 0;
                if (a && now - a < cooldown) return true;
            } catch (e) {}
            try {
                var b = parseInt(sessionStorage.getItem(KEY), 10) || 0;
                if (b && now - b < cooldown) return true;
            } catch (e) {}
            return false;
        }

        function mark() {
            var now = String(Date.now());
            try {
                localStorage.setItem(KEY, now);
            } catch (e) {}
            try {
                sessionStorage.setItem(KEY, now);
            } catch (e) {}
        }

        if (recentlySeen()) return;

        var card = root.querySelector(".icp-card");
        var lastFocus = null;
        var timer = null;
        var shown = false;

        function typingNow() {
            var a = document.activeElement;
            if (!a) return false;
            var t = (a.tagName || "").toLowerCase();
            return t === "input" || t === "textarea" || t === "select" || a.isContentEditable;
        }

        function focusables() {
            return card.querySelectorAll('a[href], button:not([disabled]), input, [tabindex]:not([tabindex="-1"])');
        }

        function close() {
            if (!shown) return;
            shown = false;
            clearTimeout(timer);
            root.classList.remove("icp-show");
            document.documentElement.style.overflow = "";
            document.body.classList.remove("icp-open");
            document.removeEventListener("keydown", onKey);
            setTimeout(function() {
                root.hidden = true;
            }, 260);
            if (lastFocus && lastFocus.focus) {
                try {
                    lastFocus.focus();
                } catch (e) {}
            }
        }

        function engaged() {
            // The visitor is reading or touching it, so it must not close by itself any more.
            clearTimeout(timer);
            root.classList.add("icp-engaged");
        }

        function onKey(e) {
            if (e.key === "Escape") {
                close();
                return;
            }
            if (e.key !== "Tab") return;
            var f = focusables();
            if (!f.length) return;
            var first = f[0],
                last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }

        function show() {
            if (shown) return;
            // Never interrupt someone who is typing, or who already opened the chat.
            if (typingNow() || document.querySelector("#icb.icb-open")) return;
            if (document.hidden) {
                document.addEventListener("visibilitychange", function once() {
                    if (!document.hidden) {
                        document.removeEventListener("visibilitychange", once);
                        show();
                    }
                });
                return;
            }

            shown = true;
            mark();
            lastFocus = document.activeElement;
            root.hidden = false;
            document.body.classList.add("icp-open");
            document.documentElement.style.overflow = "hidden";
            requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                    root.classList.add("icp-show");
                });
            });

            var closeBtn = root.querySelector(".icp-close");
            if (closeBtn) closeBtn.focus({
                preventScroll: true
            });
            document.addEventListener("keydown", onKey);

            if (auto > 0) timer = setTimeout(close, auto);
        }

        root.addEventListener("click", function(e) {
            if (e.target === root || e.target.closest("[data-icp-close]")) close();
        });
        ["mouseenter", "touchstart", "focusin", "wheel"].forEach(function(ev) {
            card.addEventListener(ev, engaged, {
                passive: true
            });
        });

        setTimeout(show, delay);
    })();
</script>
@endunless