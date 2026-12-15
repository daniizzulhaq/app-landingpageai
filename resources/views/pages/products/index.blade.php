@extends('layouts.app')

@section('title', $category?->name ?? __('All products'))

@section('content')
    <div class="catalog-page mx-auto max-w-[1280px] px-5 pt-12 sm:px-8 lg:pt-16" x-data="{ loading: false }" @pageshow.window="loading = false">
        <header>
            <p class="text-xs font-semibold tracking-[0.18em] text-muted uppercase">{{ __('Catalogue') }}</p>
            <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight sm:text-5xl">{{ $category?->name ?? __('All products') }}</h1>
            @if ($category?->description)
                <p class="mt-3 max-w-xl text-lg text-muted">{{ $category->description }}</p>
            @endif
        </header>

        {{-- Filters --}}
        <form id="catalog-search" method="GET" action="{{ route('products.index') }}" class="catalog-filters mt-10 space-y-5" role="search" @submit="loading = true" x-ref="filters">
            @if ($category)
                <input type="hidden" name="kategori" value="{{ $category->slug }}">
            @endif

            <div class="flex flex-col gap-3 sm:flex-row">
                <label class="relative flex-1">
                    <span class="sr-only">{{ __('Search products') }}</span>
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-muted" />
                    <input type="search" name="q" value="{{ $search }}" maxlength="80" placeholder="{{ __('Search products…') }}"
                        class="h-12 w-full rounded-xl border border-line bg-surface pr-4 pl-12 text-[15px] placeholder:text-muted/70 hover:border-ink/25 focus:border-accent focus:ring-2 focus:ring-accent/20 focus:outline-none">
                </label>
                <label class="flex items-center gap-3">
                    <span class="text-sm font-semibold whitespace-nowrap text-muted">{{ __('Sort by') }}</span>
                    <select name="urut" @change="loading = true; $refs.filters.submit()"
                        class="h-12 rounded-xl border border-line bg-surface pr-10 pl-4 text-[15px] hover:border-ink/25 focus:border-accent focus:ring-2 focus:ring-accent/20 focus:outline-none">
                        @foreach (['popular' => __('Most popular'), 'newest' => __('Newest'), 'price_asc' => __('Price: low to high'), 'price_desc' => __('Price: high to low')] as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <x-button type="submit" variant="dark" class="h-12">{{ __('Search') }}</x-button>
            </div>

            <nav aria-label="{{ __('Categories') }}" class="no-scrollbar -mx-5 flex gap-2 overflow-x-auto px-5 sm:mx-0 sm:flex-wrap sm:px-0">
                @php($chip = 'inline-flex h-10 shrink-0 items-center rounded-full border px-4 text-sm font-semibold transition-colors')
                <a href="{{ route('products.index', array_filter(['q' => $search ?: null, 'urut' => $sort !== 'popular' ? $sort : null])) }}" @click="loading = true"
                    @class([$chip, 'border-ink bg-ink text-canvas' => ! $category, 'border-line bg-surface text-muted hover:text-ink' => $category]) @if (! $category) aria-current="page" @endif>
                    {{ __('All') }}
                </a>
                @foreach ($categories as $cat)
                    @php($active = $category?->is($cat))
                    <a href="{{ route('products.index', array_filter(['kategori' => $cat->slug, 'q' => $search ?: null, 'urut' => $sort !== 'popular' ? $sort : null])) }}" @click="loading = true"
                        @class([$chip, 'border-ink bg-ink text-canvas' => $active, 'border-line bg-surface text-muted hover:text-ink' => ! $active]) @if ($active) aria-current="page" @endif>
                        {{ $cat->name }}
                    </a>
                @endforeach
            </nav>
        </form>

        <p class="mt-8 text-sm text-muted" aria-live="polite">
            @if ($search !== '')
                {{ trans_choice(':count result for “:q”|:count results for “:q”', $products->total(), ['count' => $products->total(), 'q' => $search]) }}
            @else
                {{ trans_choice(':count product|:count products', $products->total(), ['count' => $products->total()]) }}
            @endif
        </p>

        {{-- Skeleton while the next page of results loads --}}
        <div x-cloak x-show="loading" class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4" aria-hidden="true">
            @for ($i = 0; $i < 8; $i++)
                <div class="overflow-hidden rounded-2xl border border-line bg-surface">
                    <div class="skeleton aspect-[4/3]"></div>
                    <div class="space-y-3 p-5">
                        <div class="skeleton h-4 w-3/4 rounded"></div>
                        <div class="skeleton h-3 w-full rounded"></div>
                        <div class="skeleton h-6 w-1/3 rounded"></div>
                    </div>
                </div>
            @endfor
        </div>

        <div x-show="! loading">
            @if ($products->isEmpty())
                @include('partials.empty-state', [
                    'icon' => 'search-x',
                    'title' => __('No products found'),
                    'text' => __('Try another keyword or category.'),
                    'action' => ['label' => __('Clear filters'), 'href' => route('products.index')],
                ])
            @else
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                <div class="mt-12">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
@endsection
