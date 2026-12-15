<!DOCTYPE html>
<html lang="{{ \App\Support\Locales::html() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title') — {{ __('Admin') }} {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;450;500;550;600;650;700&family=DM+Serif+Display:ital@0;1&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh" x-data="{ nav: false }" @keydown.escape.window="nav = false">
    <a href="#main" class="sr-only z-[80] rounded-xl bg-ink px-4 py-3 font-semibold text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3">{{ __('Skip to content') }}</a>

    @php
        $awaiting = \App\Models\Order::query()->where('status', \App\Enums\OrderStatus::AwaitingVerification)->count();
        $menu = [
            ['admin.dashboard', 'layout-dashboard', __('Dashboard'), 'admin.dashboard'],
            ['admin.orders.index', 'receipt', __('Orders'), 'admin.orders.*'],
            ['admin.products.index', 'boxes', __('Products'), 'admin.products.*'],
            ['admin.categories.index', 'tags', __('Categories'), 'admin.categories.*'],
            ['admin.payment-methods.index', 'wallet', __('Payment methods'), 'admin.payment-methods.*'],
            ['admin.testimonials.index', 'message-square-quote', __('Reviews'), 'admin.testimonials.*'],
            ['admin.faqs.index', 'circle-help', __('FAQ'), 'admin.faqs.*'],
            ['admin.settings.edit', 'settings', __('Settings'), 'admin.settings.*'],
        ];
    @endphp

    {{-- Sidebar (drawer on mobile) --}}
    <div x-cloak x-show="nav" class="fixed inset-0 z-40 bg-ink/40 lg:hidden" @click="nav = false" aria-hidden="true"></div>
    <aside id="admin-nav" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-line bg-surface transition-transform lg:translate-x-0"
        :class="nav && 'translate-x-0'" x-trap.inert="nav && window.innerWidth < 1024">
        <div class="flex h-16 items-center justify-between border-b border-line px-5">
            <a href="{{ route('admin.dashboard') }}" class="rounded-lg"><x-logo /></a>
            <button type="button" class="grid size-9 place-items-center rounded-lg hover:bg-ink/5 lg:hidden" @click="nav = false">
                <span class="sr-only">{{ __('Close menu') }}</span><x-icon name="x" class="size-5" />
            </button>
        </div>
        <nav aria-label="{{ __('Admin navigation') }}" class="flex-1 overflow-y-auto p-3">
            <ul class="space-y-0.5">
                @foreach ($menu as [$route, $icon, $label, $pattern])
                    @php($active = request()->routeIs($pattern))
                    <li>
                        <a href="{{ route($route) }}" @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-[15px] font-medium transition-colors',
                            'bg-ink text-canvas' => $active,
                            'text-muted hover:bg-canvas hover:text-ink' => ! $active,
                        ]) @if ($active) aria-current="page" @endif>
                            <x-icon :name="$icon" class="size-[18px]" />
                            <span class="flex-1">{{ $label }}</span>
                            @if ($route === 'admin.orders.index' && $awaiting > 0)
                                <span class="rounded-full bg-warning px-2 py-0.5 text-xs font-bold text-ink" title="{{ __('Awaiting verification') }}">{{ $awaiting }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="space-y-3 border-t border-line p-4">
            <nav aria-label="{{ __('Language') }}" class="flex items-center gap-1 text-sm font-semibold">
                @foreach (\App\Support\Locales::all() as $code => $locale)
                    <a href="{{ route('admin.locale', $code) }}" lang="{{ $locale['html'] }}" @class(['rounded-lg px-2 py-1', 'bg-accent-soft text-accent' => app()->getLocale() === $code, 'text-muted hover:text-ink' => app()->getLocale() !== $code])
                        @if (app()->getLocale() === $code) aria-current="true" @endif>{{ $locale['label'] }}</a>
                @endforeach
            </nav>
            <div class="flex items-center justify-between gap-2 text-sm">
                <span class="truncate text-muted">{{ auth()->user()->email }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1 font-semibold text-muted hover:bg-canvas hover:text-ink">
                        <x-icon name="log-out" class="size-4" /> {{ __('Log out') }}
                    </button>
                </form>
            </div>
            <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:text-accent-hover">
                {{ __('View store') }} <x-icon name="external-link" class="size-3.5" />
            </a>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-canvas/85 px-5 backdrop-blur-md sm:px-8">
            <button type="button" class="-ml-2 grid size-10 place-items-center rounded-lg hover:bg-ink/5 lg:hidden" @click="nav = true" aria-controls="admin-nav" :aria-expanded="nav.toString()">
                <span class="sr-only">{{ __('Open menu') }}</span><x-icon name="menu" class="size-5" />
            </button>
            <p class="truncate font-semibold">@yield('title')</p>
        </header>
        <main id="main" tabindex="-1" class="mx-auto max-w-[1200px] px-5 py-8 focus:outline-none sm:px-8">
            @yield('content')
        </main>
    </div>

    <x-toast />
</body>
</html>
