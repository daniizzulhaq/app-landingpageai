@php
    $links = [
        ['label' => __('Home'), 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => __('How to order'), 'href' => route('home').'#how-to-order', 'active' => false],
        ['label' => __('FAQ'), 'href' => route('home').'#faq', 'active' => false],
        ['label' => __('Track order'), 'href' => route('orders.check'), 'active' => request()->routeIs('orders.*')],
    ];
    $productsActive = request()->routeIs('products.*');
@endphp

<div class="announcement-bar">
    <span>{{ __('Small tools. Extraordinary possibilities.') }}</span>
    <a href="{{ route('products.index') }}">{{ __('Discover your next favourite') }} <x-icon name="plus" class="size-3.5" /></a>
</div>
<header
    x-data="{ drawer: false }"
    @keydown.escape.window="drawer = false"
    class="site-header sticky top-0 z-50 border-b border-line bg-canvas"
>
    <div class="mx-auto flex h-[80px] max-w-[1280px] items-center gap-6 px-5 sm:px-8">
        <a href="{{ route('home') }}" class="shrink-0 rounded-xl" aria-label="{{ config('app.name') }} — {{ __('Home') }}">
            <x-logo />
        </a>

        {{-- Desktop navigation --}}
        <nav aria-label="{{ __('Main navigation') }}" class="hidden flex-1 justify-center lg:flex">
            <ul class="flex items-center gap-1 text-[15px] font-medium">
                <li>
                    <a href="{{ $links[0]['href'] }}" @class(['rounded-lg px-3 py-2 transition-colors', 'text-ink' => $links[0]['active'], 'text-muted hover:text-ink' => ! $links[0]['active']]) @if ($links[0]['active']) aria-current="page" @endif>{{ $links[0]['label'] }}</a>
                </li>

                {{-- Products + category dropdown --}}
                <li class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.stop="open = false; $refs.trigger.focus()">
                    <button
                        type="button"
                        x-ref="trigger"
                        @click="open = ! open"
                        :aria-expanded="open.toString()"
                        aria-expanded="false"
                        aria-controls="nav-products-menu"
                        @class(['inline-flex items-center gap-1 rounded-lg px-3 py-2 transition-colors', 'text-ink' => $productsActive, 'text-muted hover:text-ink' => ! $productsActive])
                    >
                        {{ __('Products') }}
                        <x-icon name="chevron-down" class="size-4 transition-transform" ::class="open && 'rotate-180'" />
                    </button>

                    <div
                        id="nav-products-menu"
                        x-cloak
                        x-show="open"
                        class="absolute top-full left-1/2 mt-3 w-[560px] -translate-x-1/2 rounded-2xl border border-line bg-surface p-3 shadow-pop"
                    >
                        <ul class="grid grid-cols-2 gap-1">
                            @forelse ($navCategories as $category)
                                <li>
                                    <a href="{{ route('products.index', ['kategori' => $category->slug]) }}" class="flex gap-3 rounded-xl p-3 hover:bg-canvas">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-accent-soft text-accent">
                                            <x-icon :name="$category->icon ?: 'package'" class="size-5" />
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-semibold text-ink">{{ $category->name }}</span>
                                            <span class="mt-0.5 block truncate text-[13px] text-muted">{{ $category->description }}</span>
                                        </span>
                                    </a>
                                </li>
                            @empty
                                <li class="col-span-2 p-3 text-sm text-muted">{{ __('No categories yet.') }}</li>
                            @endforelse
                        </ul>
                        <a href="{{ route('products.index') }}" class="mt-2 flex items-center justify-between rounded-xl bg-canvas px-4 py-3 text-sm font-semibold text-ink hover:text-accent">
                            {{ __('See all products') }}
                            <x-icon name="arrow-right" class="size-4" />
                        </a>
                    </div>
                </li>

                @foreach (array_slice($links, 1) as $link)
                    <li>
                        <a href="{{ $link['href'] }}" @class(['rounded-lg px-3 py-2 transition-colors', 'text-ink' => $link['active'], 'text-muted hover:text-ink' => ! $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="ml-auto flex items-center gap-3 lg:ml-0">
            <a href="{{ route('products.index') }}#catalog-search" class="nav-search grid size-10 place-items-center rounded-full hover:bg-paper" aria-label="{{ __('Search products') }}"><x-icon name="search" class="size-5" /></a>
            <x-lang-switcher class="hidden sm:flex" />
            <div class="hidden sm:block"><x-button :href="route('products.index')" variant="dark" size="sm" class="h-10 px-4" icon="shopping-bag">{{ __('Shop now') }}</x-button></div>

            <button
                type="button"
                class="-mr-2 grid size-11 place-items-center rounded-xl text-ink hover:bg-ink/5 lg:hidden"
                @click="drawer = true"
                :aria-expanded="drawer.toString()"
                aria-expanded="false"
                aria-controls="mobile-drawer"
            >
                <span class="sr-only">{{ __('Open menu') }}</span>
                <x-icon name="menu" class="size-6" />
            </button>
        </div>
    </div>

    {{-- Mobile drawer (from the right) --}}
    <div x-cloak x-show="drawer" class="fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true" aria-labelledby="mobile-drawer-title">
        <div class="absolute inset-0 bg-ink/40" @click="drawer = false" aria-hidden="true"></div>

        <div
            id="mobile-drawer"
            x-show="drawer"
            x-trap.noscroll.inert="drawer"
            x-transition:enter="transition-transform duration-300 ease-out"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition-transform duration-200 ease-in"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="absolute inset-y-0 right-0 flex w-[min(88vw,380px)] flex-col bg-surface shadow-pop"
        >
            <div class="flex h-[68px] items-center justify-between border-b border-line px-5">
                <h2 id="mobile-drawer-title" class="sr-only">{{ __('Menu') }}</h2>
                <x-logo />
                <button type="button" class="-mr-2 grid size-11 place-items-center rounded-xl hover:bg-ink/5" @click="drawer = false">
                    <span class="sr-only">{{ __('Close menu') }}</span>
                    <x-icon name="x" class="size-6" />
                </button>
            </div>

            <nav aria-label="{{ __('Main navigation') }}" class="flex-1 overflow-y-auto px-3 py-4">
                <ul class="space-y-1 text-base font-semibold">
                    <li><a href="{{ $links[0]['href'] }}" @click="drawer = false" class="block rounded-xl px-3 py-3 hover:bg-canvas" @if ($links[0]['active']) aria-current="page" @endif>{{ $links[0]['label'] }}</a></li>
                    <li x-data="{ open: {{ $productsActive ? 'true' : 'false' }} }">
                        <button type="button" @click="open = ! open" :aria-expanded="open.toString()" class="flex w-full items-center justify-between rounded-xl px-3 py-3 hover:bg-canvas">
                            {{ __('Products') }}
                            <x-icon name="chevron-down" class="size-5 text-muted transition-transform" ::class="open && 'rotate-180'" />
                        </button>
                        <ul x-show="open" x-collapse class="mt-1 mb-2 space-y-0.5 border-l border-line pl-3 ml-5 text-[15px] font-medium">
                            <li><a href="{{ route('products.index') }}" @click="drawer = false" class="block rounded-lg px-3 py-2.5 text-ink hover:bg-canvas">{{ __('All products') }}</a></li>
                            @foreach ($navCategories as $category)
                                <li><a href="{{ route('products.index', ['kategori' => $category->slug]) }}" @click="drawer = false" class="block rounded-lg px-3 py-2.5 text-muted hover:bg-canvas hover:text-ink">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    @foreach (array_slice($links, 1) as $link)
                        <li><a href="{{ $link['href'] }}" @click="drawer = false" class="block rounded-xl px-3 py-3 hover:bg-canvas" @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="space-y-4 border-t border-line p-5">
                <x-lang-switcher />
                <x-button :href="route('products.index')" size="lg" class="w-full" icon-right="arrow-right">{{ __('Shop now') }}</x-button>
            </div>
        </div>
    </div>
</header>
