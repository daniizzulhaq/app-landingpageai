<!DOCTYPE html>
<html lang="{{ \App\Support\Locales::html() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('Admin login') }} — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;450;500;550;600;650;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-dvh place-items-center px-5 py-10">
    <main class="w-full max-w-sm">
        <x-logo />
        <h1 class="mt-8 font-display text-3xl font-semibold tracking-tight">{{ __('Admin login') }}</h1>
        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5 rounded-2xl border border-line bg-surface p-6" x-data="{ busy: false }" @submit="busy = true">
            @csrf
            <x-input name="email" type="email" :label="__('Email')" required autofocus autocomplete="username" />
            <x-input name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-line accent-[#4F5D47]"> {{ __('Remember me') }}
            </label>
            <x-button type="submit" class="w-full" ::disabled="busy">{{ __('Log in') }}</x-button>
        </form>
    </main>
    <x-toast />
</body>
</html>
