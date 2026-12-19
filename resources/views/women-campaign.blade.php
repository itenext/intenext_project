@extends('layouts.app')

@section('title', 'Her Safety. Her Power. | Women Cyber Safety Awareness Campaign | Intenext Solutions')
@section('meta_description', 'Women-centric cyber safety awareness campaign across Bihar and Uttar Pradesh. Learn about online threats, digital safety tips and how to report cybercrime.')
@section('og_image', asset('images/cyber/session-microphone.jpg'))

@section('content')
    @php
        $amazonUrl = 'https://amzn.in/d/00ihATwS';

        $wcAudience = [
            ['School & college students', 'Safe habits for the first years online.'],
            ['Young women', 'Confidence with social media, apps and payments.'],
            ['Working women', 'Protect accounts, money and professional identity.'],
            ['Homemakers', 'Spot fraud calls, messages and fake offers at home.'],
            ['Senior citizens', 'Simple steps against OTP, UPI and call frauds.'],
            ['Community groups', 'Sessions for groups, societies and organisations.'],
        ];

        $wcThreats = [
            ['OTP & UPI fraud', 'Fraudsters pressure you to share an OTP or approve a "collect" request. Never share your OTP or UPI PIN. You do not need a PIN to receive money.'],
            ['Cyberstalking', 'Repeated, unwanted tracking or contact online. Save evidence, block the person and report it.'],
            ['Online harassment', 'Abusive messages, trolling or threats. Take screenshots, report to the platform and do not engage.'],
            ['Fake profiles', 'Accounts that copy a real person or invent one to gain trust. Verify before you accept or reply.'],
            ['Identity theft', 'Misuse of your name, photos or documents. Share ID copies only when truly needed.'],
            ['Sextortion', 'Threats to leak private images unless you pay. Do not pay, stop contact, keep the evidence and report it.'],
            ['Gaming-related risks', 'Chats with strangers, in-game purchases and oversharing. Keep personal details private.'],
            ['AI voice-cloning scams', 'A call in a familiar voice asking for urgent money. Hang up and call back on the saved number.'],
            ['Privacy risks', 'Public profiles, live location and oversharing make you easy to target. Check your privacy settings.'],
        ];

        $wcToolkit = [
            ['Safety checklist', ['Use a strong, different password for each important account.', 'Turn on two-step verification.', 'Keep your phone and apps updated.', 'Install apps only from official stores.']],
            ['Privacy settings', ['Keep social profiles private where possible.', 'Switch off live location sharing.', 'Review who can see your photos and contact details.', 'Think before you post personal information.']],
            ['Safe UPI practices', ['Never share your UPI PIN or OTP with anyone.', 'Do not approve a request you did not expect.', 'Check the name before you pay.', 'Never scan a QR code to receive money.']],
            ['Account protection', ['Do not click unknown links or attachments.', 'Log out on shared devices.', 'Do not share screen or remote-access codes.', 'Set a screen lock on your phone.']],
            ['After a cyber incident', ['Call 1930 immediately if money was lost.', 'Report at cybercrime.gov.in.', 'Contact your bank to block cards or accounts.', 'Save screenshots, numbers and transaction details.', 'Change your passwords.']],
        ];

        // Campaign photos: public/images/women-campaign/women-01.jpg ... women-10.jpg
        // Caption sirf verified location/date ke saath likho, warna khaali chhod do.
        // Example: 1 => 'Patna, Bihar',
        $wcCaptions = [
            // 1 => '',
        ];

        $wcGallery = collect(range(1, 10))
            ->map(fn($n) => ['file' => sprintf('women-%02d.jpg', $n), 'caption' => $wcCaptions[$n] ?? ''])
            ->filter(fn($p) => file_exists(public_path('images/women-campaign/' . $p['file'])))
            ->values();
    @endphp

    <style>
        html {
            scroll-behavior: smooth;
        }

        /* ---------- Hero ---------- */
        .wc-hero {
            position: relative;
            overflow: hidden;
            padding: 4rem 0 4.5rem;
            color: #fff;
            text-align: center;
            background:
                radial-gradient(34rem 22rem at 8% 0%, rgba(224, 64, 143, .4), transparent 60%),
                radial-gradient(34rem 22rem at 96% 100%, rgba(143, 227, 200, .25), transparent 60%),
                linear-gradient(135deg, #1d1642 0%, #3b2272 55%, #30385f 100%);
        }

        .wc-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .07;
            pointer-events: none;
            background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px);
            background-size: 44px 44px;
        }

        .wc-hero::after {
            content: "";
            position: absolute;
            width: 22rem;
            height: 22rem;
            right: -7rem;
            top: -7rem;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, .12);
            box-shadow: 0 0 0 3rem rgba(255, 255, 255, .04);
            pointer-events: none;
        }

        .wc-hero .container-x {
            position: relative;
            z-index: 1;
        }

        .wc-tag {
            display: inline-block;
            padding: .4rem 1.1rem;
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 9999px;
            background: rgba(255, 255, 255, .08);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #8fe3c8;
        }

        .wc-h1 {
            margin: 1.2rem 0 0;
            font-size: clamp(2.4rem, 7vw, 4.8rem);
            font-weight: 900;
            line-height: 1.02;
            letter-spacing: -.015em;
            color: #fff;
        }

        .wc-h1 em {
            font-style: normal;
            color: #ff7ab8;
        }

        .wc-mission {
            margin: 1.1rem 0 0;
            font-size: clamp(.9rem, 2vw, 1.2rem);
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #8fe3c8;
        }

        .wc-lead {
            margin: 1rem auto 0;
            max-width: 40rem;
            font-size: 1.05rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, .86);
        }

        .wc-counters {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: .75rem;
            max-width: 38rem;
            margin: 2.4rem auto 0;
        }

        .wc-counter {
            padding: 1.2rem .5rem;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 1.1rem;
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(4px);
        }

        .wc-counter b {
            display: block;
            font-size: clamp(2rem, 6vw, 3rem);
            font-weight: 900;
            line-height: 1;
            color: #fff;
        }

        .wc-counter span {
            display: block;
            margin-top: .45rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #cfd6f7;
        }

        .wc-geo {
            margin: 1rem 0 0;
            font-size: .875rem;
            color: #cfd6f7;
        }

        .wc-cta {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .75rem;
            margin-top: 1.8rem;
        }

        .wc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .85rem 1.7rem;
            border: 1px solid #e0408f;
            border-radius: 9999px;
            background: #e0408f;
            color: #fff;
            font-size: .9375rem;
            font-weight: 700;
            transition: all .2s ease;
        }

        .wc-btn:hover {
            background: #c32d79;
            border-color: #c32d79;
            transform: translateY(-2px);
        }

        .wc-btn-ghost {
            background: transparent;
            border-color: rgba(255, 255, 255, .55);
        }

        .wc-btn-ghost:hover {
            background: #fff;
            border-color: #fff;
            color: #3b2272;
        }

        .wc-btn-white {
            background: #fff;
            border-color: #fff;
            color: #30385f;
        }

        .wc-btn-white:hover {
            background: #e8ecf8;
            border-color: #e8ecf8;
        }

        /* ---------- Jump links ---------- */
        .wc-jump {
            background: #fff;
            border-bottom: 1px solid #e3e7f1;
        }

        .wc-jump-in {
            display: flex;
            gap: .5rem;
            padding: .85rem 0;
            overflow-x: auto;
            scrollbar-width: none;
            justify-content: center;
        }

        .wc-jump-in::-webkit-scrollbar {
            display: none;
        }

        .wc-jump a {
            flex: 0 0 auto;
            padding: .45rem 1rem;
            border: 1px solid #e3e7f1;
            border-radius: 9999px;
            font-size: .8125rem;
            font-weight: 700;
            color: #3b2272;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .wc-jump a:hover {
            background: #3b2272;
            border-color: #3b2272;
            color: #fff;
        }

        @media (max-width: 760px) {
            .wc-jump-in {
                justify-content: flex-start;
            }
        }

        /* ---------- Sections ---------- */
        .wc-sec {
            padding: 4.5rem 0;
            scroll-margin-top: 4rem;
        }

        .wc-alt {
            background: #f5f7fb;
        }

        .wc-head {
            max-width: 42rem;
            margin: 0 auto 2.6rem;
            text-align: center;
        }

        .wc-eb {
            margin: 0;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #c32d79;
        }

        .wc-head h2 {
            margin: .6rem 0 0;
            font-size: clamp(1.6rem, 3.2vw, 2.4rem);
            font-weight: 800;
            color: #202747;
        }

        .wc-head p {
            margin: .8rem 0 0;
            line-height: 1.65;
            color: #697386;
        }

        .wc-head::after {
            content: "";
            display: block;
            width: 3.5rem;
            height: 4px;
            margin: 1.1rem auto 0;
            border-radius: 4px;
            background: linear-gradient(90deg, #3b2272, #e0408f);
        }

        .wc-glance {
            display: grid;
            gap: 2rem;
            align-items: center;
        }

        @media (min-width: 900px) {
            .wc-glance {
                grid-template-columns: 1.2fr .8fr;
                gap: 3.5rem;
            }
        }

        .wc-glance h2 {
            margin: .6rem 0 0;
            font-size: clamp(1.6rem, 3.2vw, 2.4rem);
            font-weight: 800;
            color: #202747;
        }

        .wc-glance p {
            margin: 1rem 0 0;
            line-height: 1.75;
            color: #697386;
        }

        .wc-stats {
            display: grid;
            gap: .75rem;
        }

        .wc-stat {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-left: 4px solid #e0408f;
            border-radius: .8rem;
            background: #f6f1fb;
        }

        .wc-stat b {
            min-width: 2.6rem;
            font-size: 2rem;
            font-weight: 900;
            line-height: 1;
            color: #3b2272;
        }

        .wc-stat span {
            font-size: .9rem;
            font-weight: 600;
            color: #202435;
        }

        .wc-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: 1fr;
        }

        @media (min-width: 640px) {
            .wc-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .wc-grid-3 {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .wc-card {
            position: relative;
            padding: 1.5rem 1.4rem 1.4rem;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e3e7f1;
            border-radius: 1.1rem;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .wc-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 4px;
            background: #e0408f;
        }

        .wc-card:nth-child(3n+2)::before {
            background: #3b2272;
        }

        .wc-card:nth-child(3n+3)::before {
            background: #3fc6a0;
        }

        .wc-card:hover {
            transform: translateY(-4px);
            border-color: #e0408f;
            box-shadow: 0 16px 32px rgba(59, 34, 114, .14);
        }

        .wc-num {
            display: inline-flex;
            width: 2.6rem;
            height: 2.6rem;
            align-items: center;
            justify-content: center;
            border-radius: .85rem;
            background: linear-gradient(135deg, #3b2272, #e0408f);
            font-size: .8rem;
            font-weight: 800;
            color: #fff;
        }

        .wc-card h3 {
            margin: 1rem 0 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: #202747;
        }

        .wc-card p {
            margin: .5rem 0 0;
            font-size: .9rem;
            line-height: 1.65;
            color: #697386;
        }

        /* ---------- Gallery ---------- */
        .wcg-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-auto-rows: 9rem;
            grid-auto-flow: dense;
            gap: .75rem;
        }

        @media (min-width: 640px) {
            .wcg-grid {
                grid-auto-rows: 11rem;
                gap: 1rem;
            }
        }

        @media (min-width: 1024px) {
            .wcg-grid {
                grid-template-columns: repeat(4, 1fr);
                grid-auto-rows: 13rem;
            }
        }

        .wcg-item {
            position: relative;
            display: block;
            width: 100%;
            height: 100%;
            padding: 0;
            overflow: hidden;
            border: 0;
            border-radius: 1.1rem;
            background: #e8ecf8;
            cursor: zoom-in;
            box-shadow: 0 8px 22px rgba(32, 39, 71, .12);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .wcg-item:first-child,
        .wcg-item:nth-child(6) {
            grid-column: span 2;
            grid-row: span 2;
        }

        .wcg-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(59, 34, 114, .25);
        }

        .wcg-item:focus-visible {
            outline: 3px solid #e0408f;
            outline-offset: 3px;
        }

        .wcg-item img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .wcg-item:hover img {
            transform: scale(1.06);
        }

        .wcg-item::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(29, 22, 66, .7), transparent 55%);
            opacity: 0;
            transition: opacity .25s ease;
        }

        .wcg-item:hover::after {
            opacity: 1;
        }

        .wcg-n {
            position: absolute;
            top: .65rem;
            left: .65rem;
            z-index: 1;
            padding: .2rem .6rem;
            border-radius: 9999px;
            background: rgba(29, 22, 66, .75);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .08em;
            color: #fff;
        }

        .wcg-cap {
            position: absolute;
            inset: auto 0 0 0;
            z-index: 1;
            padding: .8rem 1rem;
            text-align: left;
            font-size: .85rem;
            font-weight: 700;
            color: #fff;
            opacity: 0;
            transform: translateY(6px);
            transition: all .25s ease;
        }

        .wcg-item:hover .wcg-cap {
            opacity: 1;
            transform: none;
        }

        .wcl {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(20, 14, 50, .94);
        }

        .wcl.is-open {
            display: flex;
        }

        .wcl figure {
            margin: 0;
            width: 100%;
            max-width: 1100px;
            text-align: center;
        }

        .wcl img {
            display: block;
            max-width: 100%;
            max-height: 78vh;
            margin: 0 auto;
            border-radius: .75rem;
        }

        .wcl figcaption {
            margin-top: .9rem;
            font-size: .95rem;
            font-weight: 600;
            color: #fff;
        }

        .wcl button {
            position: absolute;
            display: inline-flex;
            width: 2.75rem;
            height: 2.75rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 9999px;
            background: rgba(255, 255, 255, .12);
            font-size: 1.3rem;
            line-height: 1;
            color: #fff;
            cursor: pointer;
            transition: all .2s ease;
        }

        .wcl button:hover {
            background: #e0408f;
            border-color: #e0408f;
        }

        .wcl .wcl-x {
            top: 1rem;
            right: 1rem;
        }

        .wcl .wcl-prev {
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .wcl .wcl-next {
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        @media (max-width: 640px) {

            .wcl .wcl-prev,
            .wcl .wcl-next {
                top: auto;
                bottom: 1rem;
                transform: none;
            }
        }

        /* ---------- Toolkit ---------- */
        .wc-tk {
            display: grid;
            gap: 1.5rem;
            align-items: start;
            max-width: 66rem;
            margin: 0 auto;
        }

        @media (min-width: 900px) {
            .wc-tk {
                grid-template-columns: 1.5fr 1fr;
            }
        }

        .wc-acc {
            display: grid;
            gap: .75rem;
        }

        .wc-acc details {
            background: #fff;
            border: 1px solid #e3e7f1;
            border-radius: 1rem;
            transition: border-color .2s ease;
        }

        .wc-acc details[open] {
            border-color: #e0408f;
            box-shadow: 0 10px 24px rgba(59, 34, 114, .1);
        }

        .wc-acc summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.1rem 1.35rem;
            font-size: 1.02rem;
            font-weight: 800;
            color: #202747;
            cursor: pointer;
            list-style: none;
        }

        .wc-acc summary::-webkit-details-marker {
            display: none;
        }

        .wc-acc summary::after {
            content: "+";
            font-size: 1.5rem;
            font-weight: 400;
            line-height: 1;
            color: #e0408f;
        }

        .wc-acc details[open] summary::after {
            content: "\2212";
        }

        .wc-acc ul {
            margin: 0;
            padding: 0 1.35rem 1.25rem 2.6rem;
            color: #202435;
        }

        .wc-acc li {
            margin-top: .4rem;
            font-size: .93rem;
            line-height: 1.6;
        }

        .wc-acc li::marker {
            color: #e0408f;
        }

        .wc-side {
            padding: 1.75rem 1.5rem;
            border-radius: 1.2rem;
            color: #fff;
            background: linear-gradient(135deg, #1d1642, #3b2272);
            box-shadow: 0 18px 36px rgba(29, 22, 66, .25);
        }

        @media (min-width: 900px) {
            .wc-side {
                position: sticky;
                top: 6rem;
            }
        }

        .wc-side small {
            display: block;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #8fe3c8;
        }

        .wc-side b {
            display: block;
            margin-top: .6rem;
            font-size: 3rem;
            font-weight: 900;
            line-height: 1;
            color: #fff;
        }

        .wc-side p {
            margin: .8rem 0 0;
            font-size: .9rem;
            line-height: 1.6;
            color: #cfd6f7;
        }

        .wc-side a {
            display: inline-block;
            margin-top: 1rem;
            font-weight: 800;
            color: #8fe3c8;
            text-decoration: underline;
        }

        /* ---------- Help ---------- */
        .wc-help {
            padding: 4.5rem 0;
            color: #fff;
            text-align: center;
            background: linear-gradient(135deg, #1d1642, #3b2272);
            scroll-margin-top: 4rem;
        }

        .wc-help h2 {
            margin: .6rem 0 0;
            font-size: clamp(1.6rem, 3.2vw, 2.3rem);
            font-weight: 800;
            color: #fff;
        }

        .wc-help .wc-eb {
            color: #8fe3c8;
        }

        .wc-help-grid {
            display: grid;
            gap: 1rem;
            margin: 2.2rem auto 0;
            max-width: 54rem;
        }

        @media (min-width: 720px) {
            .wc-help-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .wc-help-box {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 1.6rem 1rem;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 1.1rem;
            background: rgba(255, 255, 255, .08);
        }

        .wc-help-box b {
            display: block;
            font-size: 2.4rem;
            font-weight: 900;
            line-height: 1;
            color: #fff;
        }

        .wc-help-box a {
            color: #8fe3c8;
            font-size: 1.15rem;
            font-weight: 800;
            text-decoration: underline;
        }

        .wc-help-box span {
            display: block;
            margin-top: .6rem;
            font-size: .85rem;
            line-height: 1.5;
            color: #cfd6f7;
        }

        .wc-close {
            max-width: 44rem;
            margin: 2.4rem auto 0;
            font-size: .95rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, .82);
        }

        .wc-close strong {
            display: block;
            margin-bottom: .4rem;
            font-size: 1rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #ff7ab8;
        }

        /* ---------- Footer CTA ---------- */
        .wc-foot {
            padding: 4rem 0;
            text-align: center;
            color: #fff;
            background: radial-gradient(40rem 18rem at 90% 0%, rgba(82, 104, 181, .4), transparent 60%), linear-gradient(135deg, #202747, #30385f);
        }

        .wc-foot h2 {
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 800;
            color: #fff;
        }

        .wc-foot p {
            margin: .7rem auto 0;
            max-width: 38rem;
            line-height: 1.65;
            color: #b9c3f0;
        }

        .wc-foot .wc-cta {
            margin-top: 1.8rem;
        }

        @media (max-width: 480px) {
            .wc-hero {
                padding: 2.6rem 0 3.2rem;
            }

            .wc-counter span {
                font-size: .62rem;
                letter-spacing: .06em;
            }

            .wc-sec {
                padding: 3.2rem 0;
            }

            .wc-cta {
                flex-direction: column;
            }

            .wc-btn {
                width: 100%;
            }
        }
    </style>

    {{-- Hero --}}
    <section class="wc-hero" id="wc-campaign">
        <div class="container-x">
            <span class="wc-tag">Women-Centric Cyber Safety Awareness Campaign</span>
            <h1 class="wc-h1">Her Safety. <em>Her Power.</em></h1>
            <p class="wc-mission">10 Days. 10 Locations. One Mission.</p>
            <p class="wc-lead">Empowering women and girls across Bihar and Uttar Pradesh to navigate the digital world
                safely.</p>

            <div class="wc-counters">
                <div class="wc-counter"><b>10</b><span>Days</span></div>
                <div class="wc-counter"><b>10</b><span>Locations</span></div>
                <div class="wc-counter"><b>2</b><span>States</span></div>
            </div>
            <p class="wc-geo">Bihar &amp; Uttar Pradesh</p>

            <div class="wc-cta">
                <a href="#wc-threats" class="wc-btn">Learn Cyber Safety</a>
                <a href="#wc-toolkit" class="wc-btn wc-btn-ghost">Safety Toolkit</a>
                <a href="#wc-help" class="wc-btn wc-btn-ghost">Get Help</a>
            </div>
        </div>
    </section>

    {{-- Jump links --}}
    <nav class="wc-jump" aria-label="On this page">
        <div class="container-x">
            <div class="wc-jump-in">
                <a href="#wc-about">Overview</a>
                <a href="#wc-who">Who we empower</a>
                @if($wcGallery->count())
                    <a href="#wc-gallery">Gallery</a>
                @endif
                <a href="#wc-threats">Know the threats</a>
                <a href="#wc-toolkit">Safety toolkit</a>
                <a href="#wc-help">Report &amp; help</a>
            </div>
        </div>
    </nav>

    {{-- Campaign at a glance --}}
    <section class="wc-sec" id="wc-about">
        <div class="container-x wc-glance">
            <div class="reveal">
                <p class="wc-eb">Campaign at a glance</p>
                <h2>A women-focused cyber safety initiative</h2>
                <p>
                    This campaign informs, educates and empowers women and girls to stay safe online. Over 10 days it
                    reaches 10 locations across Bihar and Uttar Pradesh, bringing practical cyber safety knowledge
                    to students, working women, homemakers, senior citizens and community groups.
                </p>
            </div>
            <div class="wc-stats reveal">
                <div class="wc-stat"><b>10</b><span>Days of awareness</span></div>
                <div class="wc-stat"><b>10</b><span>Campaign locations</span></div>
                <div class="wc-stat"><b>2</b><span>States: Bihar &amp; Uttar Pradesh</span></div>
            </div>
        </div>
    </section>

    {{-- Who we empower --}}
    <section class="wc-sec wc-alt" id="wc-who">
        <div class="container-x">
            <div class="wc-head reveal">
                <p class="wc-eb">Who we empower</p>
                <h2>Cyber safety for every woman and girl</h2>
            </div>
            <div class="wc-grid wc-grid-3">
                @foreach($wcAudience as $i => [$title, $text])
                    <div class="wc-card reveal">
                        <span class="wc-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Campaign in pictures --}}
    @if($wcGallery->count())
        <section class="wc-sec" id="wc-gallery">
            <div class="container-x">
                <div class="wc-head reveal">
                    <p class="wc-eb">Campaign in pictures</p>
                    <h2>Moments from the campaign</h2>
                    <p>Photographs from the women-centric cyber safety awareness campaign.</p>
                </div>

                <div class="wcg-grid" id="wcg">
                    @foreach($wcGallery as $i => $p)
                        <button type="button" class="wcg-item reveal" data-src="{{ asset('images/women-campaign/' . $p['file']) }}"
                            data-caption="{{ $p['caption'] }}"
                            aria-label="Open photo {{ $i + 1 }}{{ $p['caption'] ? ': ' . $p['caption'] : '' }}">
                            <img src="{{ asset('images/women-campaign/' . $p['file']) }}"
                                alt="{{ $p['caption'] ?: 'Women cyber safety campaign photo ' . ($i + 1) }}" loading="lazy">
                            <span class="wcg-n">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            @if($p['caption'])
                                <span class="wcg-cap">{{ $p['caption'] }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Know the threats --}}
    <section class="wc-sec @if($wcGallery->count()) wc-alt @endif" id="wc-threats">
        <div class="container-x">
            <div class="wc-head reveal">
                <p class="wc-eb">Know the threats</p>
                <h2>Understand the risks, protect yourself</h2>
                <p>Short, simple explainers on the most common online dangers.</p>
            </div>
            <div class="wc-grid wc-grid-3">
                @foreach($wcThreats as $i => [$title, $text])
                    <div class="wc-card reveal">
                        <span class="wc-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Her Digital Safety Toolkit --}}
    <section class="wc-sec @if(!$wcGallery->count()) wc-alt @endif" id="wc-toolkit">
        <div class="container-x">
            <div class="wc-head reveal">
                <p class="wc-eb">Her digital safety toolkit</p>
                <h2>Practical steps you can use today</h2>
                <p>Checklists and guidance for safer accounts, payments and privacy.</p>
            </div>
            <div class="wc-tk">
                <div class="wc-acc">
                    @foreach($wcToolkit as $i => [$title, $points])
                        <details @if($i === 0) open @endif>
                            <summary>{{ $title }}</summary>
                            <ul>
                                @foreach($points as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </details>
                    @endforeach
                </div>
                <aside class="wc-side">
                    <small>Quick help</small>
                    <b>1930</b>
                    <p>National Cyber Crime Helpline. If money was lost online, call as soon as possible and report the
                        incident.</p>
                    <a href="https://cybercrime.gov.in" target="_blank" rel="noopener noreferrer">cybercrime.gov.in</a>
                </aside>
            </div>
        </div>
    </section>

    {{-- Reporting & help --}}
    <section class="wc-help" id="wc-help">
        <div class="container-x">
            <p class="wc-eb">Cybercrime reporting &amp; help</p>
            <h2>Need help? Report it right away</h2>
            <div class="wc-help-grid">
                <div class="wc-help-box"><b>1930</b><span>National Cyber Crime Helpline</span></div>
                <div class="wc-help-box"><a href="https://cybercrime.gov.in" target="_blank"
                        rel="noopener noreferrer">cybercrime.gov.in</a><span>Official cybercrime reporting portal</span>
                </div>
                <div class="wc-help-box"><b>112</b><span>If someone is in immediate danger, call emergency services</span>
                </div>
            </div>
            <p class="wc-close">
                <strong>10 Days. 10 Locations. One Mission.</strong>
                A safer digital world for every woman. Building awareness, confidence and safer digital habits among
                women and girls across Bihar and Uttar Pradesh.
            </p>
        </div>
    </section>

    {{-- Footer call-to-action --}}
    <section class="wc-foot">
        <div class="container-x">
            <h2>Bring cyber safety awareness to your community</h2>
            <p>Want a cyber awareness session for your college, organisation or community group? Get in touch with the
                Intenext Solutions team.</p>
            <div class="wc-cta">
                <a href="/contact" class="wc-btn wc-btn-white">Contact us</a>
                <a href="/cyber-security-awareness" class="wc-btn wc-btn-ghost">Cyber Awareness Programme</a>
                <a href="{{ $amazonUrl }}" target="_blank" rel="noopener noreferrer" class="wc-btn wc-btn-ghost"
                    aria-label="Get the book Webkoof on Amazon (opens in a new tab)">Get the book Webkoof</a>
            </div>
        </div>
    </section>

    {{-- Photo viewer --}}
    @if($wcGallery->count())
        <div class="wcl" id="wcl" role="dialog" aria-modal="true" aria-label="Photo viewer">
            <button type="button" class="wcl-x" aria-label="Close">&times;</button>
            <button type="button" class="wcl-prev" aria-label="Previous photo">&#8249;</button>
            <figure>
                <img src="" alt="">
                <figcaption></figcaption>
            </figure>
            <button type="button" class="wcl-next" aria-label="Next photo">&#8250;</button>
        </div>

        <script>
            (function () {
                var items = [].slice.call(document.querySelectorAll('.wcg-item'));
                var lb = document.getElementById('wcl');
                if (!items.length || !lb) return;
                var img = lb.querySelector('img'), cap = lb.querySelector('figcaption');
                var idx = 0, opener = null;

                function show(i) {
                    idx = (i + items.length) % items.length;
                    img.src = items[idx].getAttribute('data-src');
                    cap.textContent = items[idx].getAttribute('data-caption') || '';
                }
                function open(i, el) {
                    opener = el; show(i);
                    lb.classList.add('is-open');
                    document.body.style.overflow = 'hidden';
                    lb.querySelector('.wcl-x').focus();
                }
                function close() {
                    lb.classList.remove('is-open');
                    document.body.style.overflow = '';
                    if (opener) opener.focus();
                }

                items.forEach(function (b, i) { b.addEventListener('click', function () { open(i, b); }); });
                lb.querySelector('.wcl-x').addEventListener('click', close);
                lb.querySelector('.wcl-prev').addEventListener('click', function () { show(idx - 1); });
                lb.querySelector('.wcl-next').addEventListener('click', function () { show(idx + 1); });
                lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
                document.addEventListener('keydown', function (e) {
                    if (!lb.classList.contains('is-open')) return;
                    if (e.key === 'Escape') close();
                    if (e.key === 'ArrowLeft') show(idx - 1);
                    if (e.key === 'ArrowRight') show(idx + 1);
                });
            })();
        </script>
    @endif
@endsection