@extends('layouts.app')

@section('title', 'Cyber Security Awareness Training | Intenext Solutions, Patna')
@section('meta_description', 'Cyber security awareness and cyber hygiene training by Intenext Solutions, Patna. Learn how to stay safe from online fraud, phishing and data theft, and read the book Webkoof by Abhinav Das.')
@section('og_image', asset('images/cyber/session-microphone.jpg'))

@section('content')
    @php
        // Book link. Change it here if the Amazon link ever changes.
        $amazonUrl = 'https://amzn.in/d/00ihATwS';

        // Cyber Secure Bihar website.
        $csbUrl = 'https://cybersecurebihar.in/';

        // Photos live in public/images/cyber/ (not in the database).
        // To add a photo: copy the file into that folder and add one line below: [file, caption, alt text].
        $photos = [
            ['session-hygiene-programme.jpg', 'IT Security and Cyber Hygiene Training Programme', 'Abhinav Das presenting the IT Security and Cyber Hygiene Training Programme'],
            ['session-microphone.jpg', 'Cyber awareness session', 'Abhinav Das speaking at a cyber awareness session'],
            ['session-awareness-programme.jpg', 'Cyber Security Awareness Programme', 'Abhinav Das presenting the Cyber Security Awareness Programme'],
            ['cyber-champion-quiz.jpg', 'Cyber Champion Quiz 2026', 'Abhinav Das speaking at the Cyber Champion Quiz 2026'],
        ];

        // Topics (edit the text freely).
        $topics = [
            ['Online Fraud', 'How online frauds happen and how to recognise them.'],
            ['Financial Scams', 'Common money scams and how to avoid them.'],
            ['Phishing', 'Spotting fake emails, messages and websites.'],
            ['Smishing & Vishing', 'Fraud through SMS and phone calls.'],
            ['Unsafe Apps & Links', 'Staying safe from harmful apps and links.'],
            ['Safe Browsing Practices', 'Using the internet with care.'],
            ['Safe Banking Practices', 'Protecting your bank and UPI details.'],
            ['Data Protection', 'Keeping your personal information secure.'],
        ];
    @endphp

    <style>
        .cy-sh {
            text-align: center;
            max-width: 40rem;
            margin: 0 auto;
        }

        .cy-eb {
            margin: 0;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #5268b5;
        }

        .cy-sh h2 {
            margin: .6rem 0 0;
            font-size: clamp(1.6rem, 3vw, 2.25rem);
            font-weight: 700;
            color: #202747;
        }

        .cy-sh p:last-child {
            margin: .7rem 0 0;
            color: #697386;
            line-height: 1.6;
        }

        .cy-cta {
            padding: 3.5rem 0;
            text-align: center;
            background: #202747;
            color: #fff;
        }

        .cy-cta h2 {
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            color: #fff;
        }

        .cy-cta p {
            margin: .6rem 0 1.4rem;
            color: #b9c3f0;
        }

        .cy-two {
            display: grid;
            gap: 2.5rem;
            align-items: center;
        }

        @media (min-width: 1024px) {
            .cy-two {
                grid-template-columns: 1.05fr .95fr;
                gap: 3.5rem;
            }
        }

        .cy-hero-img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 3 / 2;
            object-fit: cover;
            border-radius: 1.25rem;
            box-shadow: 0 18px 40px rgba(32, 39, 71, .22);
        }

        .cy-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin-top: 1.75rem;
        }

        .cy-btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .8rem 1.6rem;
            border: 1px solid #30385f;
            border-radius: 9999px;
            background: #30385f;
            color: #fff;
            font-size: .9375rem;
            font-weight: 600;
            transition: all .2s ease;
        }

        .cy-btn:hover {
            background: #5268b5;
            border-color: #5268b5;
        }

        .cy-btn-outline {
            background: transparent;
            color: #30385f;
        }

        .cy-btn-outline:hover {
            background: #30385f;
            border-color: #30385f;
            color: #fff;
        }

        .cy-btn-light {
            background: #fff;
            border-color: #fff;
            color: #30385f;
        }

        .cy-btn-light:hover {
            background: #e8ecf8;
            border-color: #e8ecf8;
            color: #202747;
        }

        .cy-topics {
            display: grid;
            gap: 1rem;
            grid-template-columns: 1fr;
            margin-top: 3rem;
        }

        @media (min-width: 640px) {
            .cy-topics {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .cy-topics {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .cy-topic {
            padding: 1.25rem;
            background: #fff;
            border: 1px solid rgba(203, 213, 225, .7);
            border-radius: 1rem;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .cy-topic:hover {
            transform: translateY(-3px);
            border-color: #5268b5;
            box-shadow: 0 10px 24px rgba(48, 56, 95, .1);
        }

        .cy-ico {
            display: inline-flex;
            width: 2.5rem;
            height: 2.5rem;
            align-items: center;
            justify-content: center;
            border-radius: .75rem;
            background: #e8ecf8;
            color: #30385f;
        }

        .cy-topic h3 {
            margin: .9rem 0 0;
            font-size: 1rem;
            font-weight: 700;
            color: #202747;
        }

        .cy-topic p {
            margin: .35rem 0 0;
            font-size: .875rem;
            line-height: 1.55;
            color: #697386;
        }

        .cy-help {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem 1.5rem;
            margin-top: 2.5rem;
            padding: 1.25rem 1.5rem;
            background: #e8ecf8;
            border-left: 4px solid #30385f;
            border-radius: .75rem;
        }

        .cy-help strong {
            color: #202747;
        }

        .cy-help p {
            margin: 0;
            flex: 1 1 16rem;
            font-size: .9375rem;
            line-height: 1.6;
            color: #202435;
        }

        .cy-help a {
            font-weight: 700;
            color: #30385f;
            text-decoration: underline;
        }

        /* Cyber Secure Bihar feature */
        .cs-band {
            display: grid;
            gap: 2rem;
            align-items: center;
            padding: 2.25rem 1.5rem;
            border-radius: 1.5rem;
            color: #fff;
            background:
                radial-gradient(30rem 16rem at 100% 0%, rgba(82, 104, 181, .5), transparent 60%),
                linear-gradient(135deg, #202747 0%, #30385f 100%);
            box-shadow: 0 22px 44px rgba(32, 39, 71, .25);
        }

        @media (min-width: 900px) {
            .cs-band {
                grid-template-columns: 1.3fr .7fr;
                padding: 3rem;
                gap: 3rem;
            }
        }

        .cs-eb {
            margin: 0;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #b9c3f0;
        }

        .cs-band h2 {
            margin: .7rem 0 0;
            font-size: clamp(1.6rem, 3.2vw, 2.4rem);
            font-weight: 800;
            line-height: 1.15;
            color: #fff;
        }

        .cs-band p {
            margin: 1rem 0 0;
            max-width: 38rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, .86);
        }

        .cs-chips {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin: 1.3rem 0 0;
            padding: 0;
            list-style: none;
        }

        .cs-chips li {
            padding: .35rem .9rem;
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 9999px;
            background: rgba(255, 255, 255, .08);
            font-size: .8125rem;
            font-weight: 600;
            color: #fff;
        }

        .cs-side {
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 1.2rem;
            background: rgba(255, 255, 255, .08);
            text-align: center;
        }

        .cs-side small {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #b9c3f0;
        }

        .cs-side span {
            display: block;
            margin-top: .35rem;
            font-size: .85rem;
            color: #b9c3f0;
            word-break: break-all;
        }

        .cs-side .cy-btn {
            margin-top: 1.2rem;
            justify-content: center;
            width: 100%;
        }

        .cs-logo {
            display: block;
            width: 100%;
            max-width: 13rem;
            height: auto;
            margin: 0 auto 1rem;
            padding: .75rem;
            border-radius: 1.1rem;
            background: #fff;
        }

        .cy-gallery {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fill, minmax(17rem, 1fr));
            margin-top: 3rem;
        }

        .cy-photo {
            position: relative;
            display: block;
            width: 100%;
            padding: 0;
            overflow: hidden;
            border: 0;
            border-radius: 1rem;
            background: #e8ecf8;
            aspect-ratio: 3 / 2;
            cursor: zoom-in;
            box-shadow: 0 8px 22px rgba(32, 39, 71, .12);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .cy-photo:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(32, 39, 71, .22);
        }

        .cy-photo:focus-visible {
            outline: 3px solid #5268b5;
            outline-offset: 3px;
        }

        .cy-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .cy-photo:hover img {
            transform: scale(1.05);
        }

        .cy-photo span {
            position: absolute;
            inset: auto 0 0 0;
            padding: 2.2rem 1rem .85rem;
            text-align: left;
            background: linear-gradient(to top, rgba(20, 25, 55, .85), transparent);
            font-size: .875rem;
            font-weight: 600;
            color: #fff;
        }

        .cy-book {
            padding: 4.5rem 0;
            color: #fff;
            background:
                radial-gradient(50rem 24rem at 90% -10%, rgba(82, 104, 181, .45), transparent 60%),
                linear-gradient(135deg, #202747 0%, #30385f 60%, #3a4678 100%);
        }

        .cy-book-grid {
            display: grid;
            gap: 2.5rem;
            align-items: center;
        }

        @media (min-width: 900px) {
            .cy-book-grid {
                grid-template-columns: .8fr 1.2fr;
                gap: 4rem;
            }
        }

        .cy-cover {
            max-width: 24rem;
            margin: 0 auto;
            padding: 1.25rem;
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 24px 50px rgba(10, 14, 40, .4);
        }

        .cy-cover img {
            display: block;
            width: 100%;
            height: auto;
        }

        .cy-eyebrow {
            margin: 0;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #b9c3f0;
        }

        .cy-book h2 {
            margin: .7rem 0 0;
            font-size: clamp(1.75rem, 3.4vw, 2.6rem);
            font-weight: 800;
            line-height: 1.15;
            color: #fff;
        }

        .cy-book .cy-sub {
            margin: .4rem 0 0;
            font-size: 1.05rem;
            font-weight: 600;
            color: #b9c3f0;
        }

        .cy-book .cy-by {
            margin: 1rem 0 0;
            font-size: .95rem;
            color: rgba(255, 255, 255, .8);
        }

        .cy-book .cy-text {
            margin: 1.1rem 0 0;
            max-width: 34rem;
            font-size: 1rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, .85);
        }

        .cy-lb {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(10, 14, 40, .93);
        }

        .cy-lb.is-open {
            display: flex;
        }

        .cy-lb figure {
            margin: 0;
            max-width: 1100px;
            width: 100%;
            text-align: center;
        }

        .cy-lb img {
            display: block;
            max-width: 100%;
            max-height: 78vh;
            margin: 0 auto;
            border-radius: .75rem;
        }

        .cy-lb figcaption {
            margin-top: .9rem;
            font-size: .95rem;
            font-weight: 600;
            color: #fff;
        }

        .cy-lb button {
            position: absolute;
            display: inline-flex;
            width: 2.75rem;
            height: 2.75rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 9999px;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .cy-lb button:hover {
            background: #fff;
            color: #30385f;
        }

        .cy-lb .cy-x {
            top: 1rem;
            right: 1rem;
        }

        .cy-lb .cy-prev {
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .cy-lb .cy-next {
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        @media (max-width: 640px) {

            .cy-lb .cy-prev,
            .cy-lb .cy-next {
                top: auto;
                bottom: 1rem;
                transform: none;
            }
        }
    </style>

    {{-- About the programme --}}
    <section class="section">
        <div class="container-x cy-two">
            <div class="reveal">
                <p class="eyebrow">About the programme</p>
                <h2 class="mt-3 text-3xl font-bold sm:text-4xl">Cyber awareness for everyone who uses the internet</h2>
                <p class="mt-5 text-base leading-relaxed text-muted sm:text-lg">
                    Intenext Solutions conducts cyber awareness and cyber hygiene training programmes for organisations,
                    institutions and communities. The sessions explain, in simple language, how online fraud happens
                    and the everyday habits that keep your money, accounts and personal information safe.
                </p>
                <p class="mt-4 text-base leading-relaxed text-muted">
                    Sessions are led by Abhinav Das, Founder &amp; Director of Intenext Solutions and author of the book
                    <em>Webkoof</em>.
                </p>
                <div class="cy-actions">
                    <a href="/contact" class="cy-btn">Request a session</a>
                    <a href="{{ $csbUrl }}" target="_blank" rel="noopener noreferrer" class="cy-btn cy-btn-outline">Explore
                        Cyber Secure Bihar</a>
                    <a href="{{ $amazonUrl }}" target="_blank" rel="noopener noreferrer" class="cy-btn cy-btn-outline">Get
                        the book on Amazon</a>
                </div>
            </div>
            <div class="reveal">
                <img class="cy-hero-img" src="{{ asset('images/cyber/session-microphone.jpg') }}"
                    alt="Abhinav Das speaking at a cyber awareness session" width="1392" height="928">
            </div>
        </div>
    </section>

    {{-- Topics --}}
    <section class="section bg-surface">
        <div class="container-x">
            <div class="cy-sh reveal">
                <p class="cy-eb">What we cover</p>
                <h2>Topics in our awareness sessions</h2>
                <p>Explained in simple language, so that everyone can follow and use it.</p>
            </div>

            <div class="cy-topics">
                @foreach($topics as [$name, $text])
                    <div class="cy-topic reveal">
                        <span class="cy-ico" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l8 3v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V6z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                        </span>
                        <h3>{{ $name }}</h3>
                        <p>{{ $text }}</p>
                    </div>
                @endforeach
            </div>

            <div class="cy-help">
                <p>
                    <strong>Victim of a cyber fraud?</strong>
                    Call the National Cyber Crime Helpline <strong>1930</strong> or report at
                    <a href="https://cybercrime.gov.in" target="_blank" rel="noopener noreferrer">cybercrime.gov.in</a>
                    as soon as possible.
                </p>
            </div>
        </div>
    </section>

    {{-- Cyber Secure Bihar --}}
    <section class="section">
        <div class="container-x">
            <div class="cs-band reveal">
                <div>
                    <p class="cs-eb">Cyber Secure Bihar</p>
                    <h2>Explore the Cyber Secure Bihar initiative</h2>
                    <p>
                        Cyber Secure Bihar is a cyber safety awareness initiative of Bihar Police and State Bank of India,
                        with Intenext Solutions as technology partner. It teaches citizens, students, parents and teachers
                        about online safety, cybercrime prevention and safe digital banking.
                    </p>
                    <ul class="cs-chips" aria-label="What you can find on the website">
                        <li>Activities</li>
                        <li>Key cyber safety topics</li>
                        <li>Cyber quiz &amp; registration</li>
                        <li>Report cybercrime</li>
                    </ul>
                </div>
                <div class="cs-side">
                    <img class="cs-logo" src="{{ asset('images/cyber/cyber-secure-bihar-logo.webp') }}"
                        alt="Cyber Secure Bihar logo" width="500" height="500" loading="lazy">
                    <small>Official website</small>
                    <span>cybersecurebihar.in</span>
                    <a href="{{ $csbUrl }}" target="_blank" rel="noopener noreferrer" class="cy-btn cy-btn-light"
                        aria-label="Visit the Cyber Secure Bihar website (opens in a new tab)">
                        Visit the website
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7M8 7h9v9" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Photos --}}
    @if(count($photos))
        <section class="section bg-surface">
            <div class="container-x">
                <div class="cy-sh reveal">
                    <p class="cy-eb">Gallery</p>
                    <h2>From our awareness sessions</h2>
                    <p>Moments from cyber awareness and training programmes conducted by Intenext Solutions.</p>
                </div>

                <div class="cy-gallery" id="cy-gallery">
                    @foreach($photos as [$file, $caption, $alt])
                        <button type="button" class="cy-photo reveal" data-src="{{ asset('images/cyber/' . $file) }}"
                            data-caption="{{ $caption }}" data-alt="{{ $alt }}" aria-label="Open photo: {{ $caption }}">
                            <img src="{{ asset('images/cyber/' . $file) }}" alt="{{ $alt }}" loading="lazy" width="1400"
                                height="933">
                            <span>{{ $caption }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Book --}}
    <section class="cy-book" id="webkoof">
        <div class="container-x cy-book-grid">
            <div class="cy-cover">
                <img src="{{ asset('images/cyber/webkoof-book.jpg') }}"
                    alt="Cover of the book Never Be Next: Webkoof, Inns and Outs of Cybercrime by Abhinav Das" width="648"
                    height="648" loading="lazy">
            </div>
            <div>
                <p class="cy-eyebrow">The book</p>
                <h2>Never Be Next: Webkoof</h2>
                <p class="cy-sub">Inns and Outs of Cybercrime</p>
                <p class="cy-by">By Abhinav Das</p>
                <p class="cy-text">
                    A citizen's guide to staying safe from online fraud, written to build cyber safety awareness
                    across Bihar and beyond.
                </p>
                <div class="cy-actions">
                    <a href="{{ $amazonUrl }}" target="_blank" rel="noopener noreferrer" class="cy-btn cy-btn-light"
                        aria-label="Buy the book Webkoof on Amazon (opens in a new tab)">
                        Buy on Amazon
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7M8 7h9v9" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cy-cta">
        <div class="container-x">
            <h2>Want a cyber awareness session for your organisation?</h2>
            <p>Tell us about your team and we will get back to you.</p>
            <a href="/contact" class="cy-btn cy-btn-light">Contact us</a>
        </div>
    </section>

    {{-- Photo viewer --}}
    <div class="cy-lb" id="cy-lb" role="dialog" aria-modal="true" aria-label="Photo viewer">
        <button type="button" class="cy-x" aria-label="Close">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
        <button type="button" class="cy-prev" aria-label="Previous photo">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 6l-6 6 6 6" />
            </svg>
        </button>
        <figure>
            <img src="" alt="">
            <figcaption></figcaption>
        </figure>
        <button type="button" class="cy-next" aria-label="Next photo">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 6l6 6-6 6" />
            </svg>
        </button>
    </div>

    <script>
        (function () {
            var items = [].slice.call(document.querySelectorAll('.cy-photo'));
            var lb = document.getElementById('cy-lb');
            if (!items.length || !lb) return;
            var img = lb.querySelector('img');
            var cap = lb.querySelector('figcaption');
            var idx = 0, opener = null;

            function show(i) {
                idx = (i + items.length) % items.length;
                var b = items[idx];
                img.src = b.getAttribute('data-src');
                img.alt = b.getAttribute('data-alt') || '';
                cap.textContent = b.getAttribute('data-caption') || '';
            }
            function open(i, el) {
                opener = el;
                show(i);
                lb.classList.add('is-open');
                document.body.style.overflow = 'hidden';
                lb.querySelector('.cy-x').focus();
            }
            function close() {
                lb.classList.remove('is-open');
                document.body.style.overflow = '';
                if (opener) opener.focus();
            }

            items.forEach(function (b, i) { b.addEventListener('click', function () { open(i, b); }); });
            lb.querySelector('.cy-x').addEventListener('click', close);
            lb.querySelector('.cy-prev').addEventListener('click', function () { show(idx - 1); });
            lb.querySelector('.cy-next').addEventListener('click', function () { show(idx + 1); });
            lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
            document.addEventListener('keydown', function (e) {
                if (!lb.classList.contains('is-open')) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowLeft') show(idx - 1);
                if (e.key === 'ArrowRight') show(idx + 1);
            });
        })();
    </script>
@endsection