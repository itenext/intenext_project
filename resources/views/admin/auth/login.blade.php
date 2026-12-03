<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Admin Login | {{ config('intenext.name') }}</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/logo/intenext-logo.webp') }}">
    @vite(['resources/css/app.css'])
</head>

<body class="bg-hero flex min-h-screen items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">
        <div class="rounded-3xl bg-white p-8 shadow-2xl shadow-black/20 sm:p-10">
            <img src="{{ asset('images/logo/intenext-logo.webp') }}" alt="{{ config('intenext.name') }}"
                width="80" height="80" class="mx-auto h-20 w-20 object-contain">

            <h1 class="mt-5 text-center text-2xl font-extrabold">Admin Login</h1>
            <p class="mt-1 text-center text-sm text-muted">Sign in to manage the website.</p>

            <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="field-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username" class="field-input">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="field-label">Password</label>
                    <input id="password" name="password" type="password" required
                        autocomplete="current-password" class="field-input">
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                    Keep me signed in on this device
                </label>

                <button type="submit" class="btn btn-primary w-full">Sign In</button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-white/70">
            <a href="{{ url('/') }}" class="transition hover:text-white">&larr; Back to website</a>
        </p>
    </div>

</body>

</html>