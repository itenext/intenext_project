<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('intenext.name') . ' | ' . config('intenext.positioning'))</title>
    <meta name="description" content="@yield('meta_description', 'Intenext Solutions is a Patna-based software development, IT solutions and digital marketing company serving businesses across Bihar since 2013.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#30385F">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('intenext.name') }}">
    <meta property="og:title" content="@yield('title', config('intenext.name'))">
    <meta property="og:description" content="@yield('meta_description', config('intenext.positioning'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo/intenext-logo.webp') }}">

    <link rel="icon" type="image/webp" href="{{ asset('images/logo/intenext-logo.webp') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- VITE TEST -->
    @stack('head')
</head>

<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-brand">Skip to content</a>

    <x-site.header />

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    <x-site.footer />
    <x-site.whatsapp-button />

    @stack('scripts')
</body>

</html>