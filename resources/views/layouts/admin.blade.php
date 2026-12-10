<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Dashboard') | Intenext Admin</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/logo/intenext-logo.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    @stack('head')
</head>

<body class="bg-surface text-ink antialiased">

    @php
    $adminUser = auth()->user();
    $navGroups = \App\Support\AdminAccess::groupedModulesFor($adminUser);
    @endphp

    <div id="admin-overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

    <aside id="admin-sidebar"
        class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-brand-deep text-white/80 transition-transform duration-200 lg:translate-x-0">

        <div class="flex h-20 shrink-0 items-center gap-3 border-b border-white/10 px-5">
            <span class="inline-flex rounded-xl bg-white p-1.5">
                <img src="{{ asset('images/logo/intenext-logo.webp') }}" alt="" width="40" height="40" class="h-10 w-10 object-contain">
            </span>
            <div>
                <p class="text-sm font-bold leading-tight text-white">Intenext</p>
                <p class="text-xs text-white/60">Admin Panel</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 pb-6" aria-label="Admin">
            @foreach($navGroups as $group => $items)
            <p class="mt-5 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">{{ $group }}</p>

            @foreach($items as $key => $module)
            @php
            $url = \App\Support\AdminAccess::url($key);
            $active = $key === 'dashboard'
            ? request()->routeIs('admin.dashboard')
            : request()->routeIs("admin.{$key}.*");
            @endphp

            @if($url)
            <a href="{{ $url }}" @if($active) aria-current="page" @endif
                class="mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-white/15 text-white' : 'hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="{{ $module['icon'] }}" class="h-4 w-4 shrink-0"></i>
                {{ $module['label'] }}
            </a>
            @else
            <span aria-disabled="true" title="Coming soon"
                class="mt-1 flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-white/35">
                <i data-lucide="{{ $module['icon'] }}" class="h-4 w-4 shrink-0"></i>
                <span class="flex-1">{{ $module['label'] }}</span>
                <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide">Soon</span>
            </span>
            @endif
            @endforeach
            @endforeach
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200/70 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button id="admin-menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="admin-sidebar"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-brand lg:hidden">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <h1 class="text-lg font-bold text-brand-deep">@yield('heading', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="hidden text-sm font-medium text-muted transition hover:text-brand sm:inline">
                    View website
                </a>

                <a href="{{ route('admin.account.edit') }}" title="My Account" class="hidden text-right transition hover:opacity-80 sm:block">
                    <span class="block text-sm font-semibold leading-tight text-brand-deep">{{ $adminUser->name }}</span>
                    <span class="block text-xs text-muted">{{ \App\Support\AdminAccess::roleLabel($adminUser->role) }}</span>
                </a>
                <a href="{{ route('admin.account.edit') }}" aria-label="My Account"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-brand sm:hidden">
                    <i data-lucide="user" class="h-5 w-5"></i>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-brand transition hover:bg-brand hover:text-white">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8">
            @if(session('success'))
            <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>

</html>