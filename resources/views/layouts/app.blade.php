@php
    $seo = \App\Support\Seo::forCurrentRoute();

    $pageTitle = $seo?->meta_title
        ?: (trim($__env->yieldContent('title')) ?: config('intenext.name') . ' | ' . config('intenext.positioning'));

    $pageDescription = $seo?->meta_description
        ?: (trim($__env->yieldContent('meta_description')) ?: 'Intenext Solutions is a Patna-based software development, IT solutions and digital marketing company serving businesses across Bihar since 2013.');

    // Default share image (1200x630). Falls back to the logo if the file has not been added yet.
    $ogDefaultFile = file_exists(public_path('images/og-default.jpg'));
    $ogDefault = $ogDefaultFile ? asset('images/og-default.jpg') : asset('images/logo/intenext-logo.webp');

    $ogImage = $seo?->og_image
        ? asset('storage/' . $seo->og_image)
        : (trim($__env->yieldContent('og_image')) ?: $ogDefault);

    // Width, height and the large Twitter card are declared only for our own 1200x630 image.
    $ogIsDefault = $ogDefaultFile && $ogImage === $ogDefault;

    // Square favicons (Google needs a square icon, a multiple of 48px). Falls back to the logo until the files are added.
    $hasFavicons = file_exists(public_path('images/favicon/favicon-192.png'));

    // Local and staging copies are never indexed. On the live site an admin-set robots value applies.
    $robots = !app()->isProduction()
        ? 'noindex,nofollow'
        : (($seo && in_array($seo->robots, \App\Support\Seo::ROBOTS, true) && $seo->robots !== 'index,follow') ? $seo->robots : null);

    // Analytics loads only on the live site and only for a correctly formatted ID.
    $gaId = (string) config('intenext.ga_id');
    $showAnalytics = app()->isProduction() && preg_match('/^G-[A-Z0-9]{4,20}$/', $gaId);

    $gsc = (string) config('intenext.gsc_verification');
    $showGsc = (bool) preg_match('/^[A-Za-z0-9_-]{20,100}$/', $gsc);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#30385F">
    @if($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif
    @if($showGsc)
        <meta name="google-site-verification" content="{{ $gsc }}">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="{{ config('intenext.name') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    @if($ogIsDefault)
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif
    <meta property="og:image:alt" content="{{ config('intenext.name') }}">
    <meta name="twitter:card" content="{{ $ogIsDefault ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @if($hasFavicons)
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon/favicon-192.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/favicon/apple-touch-icon.png') }}">
    @else
        <link rel="icon" type="image/webp" href="{{ asset('images/logo/intenext-logo.webp') }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    @if($showAnalytics)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif
</head>

<body class="flex min-h-screen flex-col">
    <a href="#main"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand">Skip
        to content</a>

    <x-site.header />

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    <x-site.footer />
    <x-site.chatbot />
    <x-site.welcome-popup />

    @stack('scripts')
</body>

</html>