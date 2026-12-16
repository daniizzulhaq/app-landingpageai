<!DOCTYPE html>
<html lang="{{ \App\Support\Locales::html() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') — {{ config('app.name') }}@else{{ config('app.name') }} — {{ __('Premium digital products, flexible payments') }}@endif</title>
    <meta name="description" content="@yield('meta_description', __('Premium digital products at USD prices. Choose your payment method and get your order fast.'))">
    <meta name="theme-color" content="#FAF9F6">

    @if (request()->route()?->getName())
        @foreach (\App\Support\Locales::all() as $code => $locale)
            <link rel="alternate" hreflang="{{ $locale['html'] }}" href="{{ \App\Support\Locales::switchUrl($code) }}">
        @endforeach
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;450;500;550;600;650;700&family=DM+Serif+Display:ital@0;1&family=Noto+Sans+SC:wght@400;500;700&family=Noto+Serif+SC:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="storefront flex min-h-dvh flex-col">
    <a href="#main" class="sr-only z-[80] rounded-xl bg-ink px-4 py-3 font-semibold text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
        {{ __('Skip to content') }}
    </a>

    @include('partials.navbar')

    <main id="main" tabindex="-1" class="flex-1 focus:outline-none">
        @yield('content')
    </main>

    @include('partials.footer')

    <x-toast />
    @stack('scripts')
</body>
</html>
