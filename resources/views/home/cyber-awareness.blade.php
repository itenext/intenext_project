@php
    // Same link as on the Cyber Awareness page.
    $chAmazon = 'https://amzn.in/d/00ihATwS';
@endphp
<style>
    .ch-grid {
        display: grid;
        gap: 2.5rem;
        align-items: center;
    }

    @media (min-width: 1024px) {
        .ch-grid {
            grid-template-columns: 1fr 1.05fr;
            gap: 4rem;
        }
    }

    .ch-chips {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin: 1.5rem 0 0;
        padding: 0;
        list-style: none;
    }

    .ch-chips li {
        padding: .35rem .85rem;
        border: 1px solid #d7dcea;
        border-radius: 9999px;
        background: #f5f7fb;
        font-size: .8125rem;
        font-weight: 600;
        color: #30385f;
    }

    .ch-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .75rem;
        margin-top: 1.9rem;
    }

    .ch-btn {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .8rem 1.5rem;
        border: 1px solid #30385f;
        border-radius: 9999px;
        background: #30385f;
        color: #fff;
        font-size: .9375rem;
        font-weight: 600;
        transition: all .2s ease;
    }

    .ch-btn:hover {
        background: #5268b5;
        border-color: #5268b5;
        gap: .7rem;
    }

    .ch-btn-outline {
        background: transparent;
        color: #30385f;
    }

    .ch-btn-outline:hover {
        background: #30385f;
        border-color: #30385f;
        color: #fff;
    }

    .ch-btn-pink {
        background: #e0408f;
        border-color: #e0408f;
    }

    .ch-btn-pink:hover {
        background: #c32d79;
        border-color: #c32d79;
    }

    .ch-collage {
        position: relative;
        display: grid;
        gap: .9rem;
        grid-template-columns: 1.25fr 1fr;
        padding-bottom: 2.5rem;
    }

    .ch-photo {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 11rem;
        object-fit: cover;
        border-radius: 1.1rem;
        box-shadow: 0 14px 30px rgba(32, 39, 71, .2);
    }

    .ch-photo-main {
        grid-row: span 2;
    }

    .ch-book {
        position: absolute;
        left: 1rem;
        bottom: 0;
        display: flex;
        align-items: center;
        gap: .9rem;
        max-width: calc(100% - 2rem);
        padding: .6rem 1.1rem .6rem .6rem;
        background: #fff;
        border: 1px solid #e3e7f1;
        border-radius: 1rem;
        box-shadow: 0 14px 30px rgba(32, 39, 71, .25);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .ch-book:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 36px rgba(32, 39, 71, .32);
    }

    .ch-book img {
        display: block;
        width: 4.25rem;
        height: 4.25rem;
        object-fit: cover;
        border-radius: .6rem;
    }

    .ch-book small {
        display: block;
        font-size: .65rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: #697386;
    }

    .ch-book strong {
        display: block;
        font-size: .95rem;
        font-weight: 800;
        line-height: 1.2;
        color: #202747;
    }

    .ch-book span {
        display: block;
        margin-top: .15rem;
        font-size: .75rem;
        font-weight: 600;
        color: #5268b5;
    }

    @media (max-width: 520px) {
        .ch-collage {
            grid-template-columns: 1fr;
        }

        .ch-photo-main {
            grid-row: auto;
        }

        .ch-photo-sub {
            display: none;
        }
    }
</style>

<section class="section">
    <div class="container-x ch-grid">
        <div class="reveal">
            <p class="eyebrow">Cyber Security Awareness</p>
            <h2 class="mt-3 text-3xl font-bold sm:text-4xl">Stay safe online, with practical cyber awareness training
            </h2>
            <p class="mt-5 text-base leading-relaxed text-muted sm:text-lg">
                Intenext Solutions conducts cyber awareness and cyber hygiene sessions for organisations,
                institutions and communities, explained in simple language by Abhinav Das, author of the book Webkoof.
            </p>

            <ul class="ch-chips" aria-label="Topics covered">
                <li>Online Fraud</li>
                <li>Phishing</li>
                <li>Financial Scams</li>
                <li>Safe Banking</li>
                <li>Data Protection</li>
            </ul>

            <div class="ch-actions">
                <a href="/cyber-security-awareness" class="ch-btn">
                    Explore Cyber Awareness
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
                <a href="{{ url('/women-cyber-safety-campaign') }}" class="ch-btn ch-btn-pink">Women Safety Campaign
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
                <a href="{{ $chAmazon }}" target="_blank" rel="noopener noreferrer" class="ch-btn ch-btn-outline"
                    aria-label="Get the book Webkoof on Amazon (opens in a new tab)">Get the book</a>
            </div>
        </div>

        <div class="ch-collage reveal">
            <img class="ch-photo ch-photo-main" src="{{ asset('images/cyber/cyber-champion-quiz.jpg') }}"
                alt="Abhinav Das speaking at the Cyber Champion Quiz 2026" loading="lazy" width="1400" height="933">
            <img class="ch-photo ch-photo-sub" src="{{ asset('images/cyber/session-microphone.jpg') }}"
                alt="Abhinav Das speaking at a cyber awareness session" loading="lazy" width="1392" height="928">
            <img class="ch-photo ch-photo-sub" src="{{ asset('images/cyber/session-hygiene-programme.jpg') }}"
                alt="IT Security and Cyber Hygiene Training Programme session" loading="lazy" width="1400" height="933">

            <a href="{{ $chAmazon }}" target="_blank" rel="noopener noreferrer" class="ch-book"
                aria-label="Webkoof by Abhinav Das, available on Amazon (opens in a new tab)">
                <img src="{{ asset('images/cyber/webkoof-book.jpg') }}" alt="" loading="lazy" width="648" height="648">
                <div>
                    <small>Book by Abhinav Das</small>
                    <strong>Never Be Next: Webkoof</strong>
                    <span>Available on Amazon</span>
                </div>
            </a>
        </div>
    </div>
</section>