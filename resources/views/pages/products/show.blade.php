@extends('layouts.app')

@php
    $t = $product->translation();
    $images = $product->galleryUrls();
    $variants = $product->variants->map(fn ($v) => [
        'id' => $v->id,
        'label' => $v->label(),
        'price' => \App\Support\Money::usd($v->price_usd),
        'stock' => $v->stock,
    ])->values();
    $productFaq = collect($t?->faq ?? [])->filter(fn ($f) => filled($f['q'] ?? null) && filled($f['a'] ?? null))->values();
    $tabs = array_filter([
        'description' => __('Description'),
        'terms' => filled($t?->terms) ? __('Terms') : null,
        'faq' => $productFaq->isNotEmpty() ? __('FAQ') : null,
    ]);
@endphp

@section('title', $product->name)
@section('meta_description', $product->short_description)

@section('content')
    <div class="product-detail-page mx-auto max-w-[1280px] px-5 pt-8 sm:px-8">
        <nav aria-label="{{ __('Breadcrumb') }}" class="text-sm text-muted">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('products.index') }}" class="hover:text-ink">{{ __('Products') }}</a></li>
                @if ($product->category)
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="hover:text-ink">{{ $product->category->name }}</a></li>
                @endif
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="truncate text-ink">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="mt-8 grid gap-10 lg:grid-cols-[1.05fr_1fr] lg:gap-14">
            {{-- Gallery --}}
            <div class="product-gallery" x-data="{ active: 0 }">
                <div class="overflow-hidden rounded-2xl border border-line bg-surface">
                    @if ($images === [])
                        <x-product-cover :product="$product" class="aspect-[4/3]" eager />
                    @else
                        @foreach ($images as $i => $src)
                            <div x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif class="relative aspect-[4/3]">
                                <div class="skeleton absolute inset-0" aria-hidden="true"></div>
                                <img src="{{ $src }}" alt="{{ $product->name }} — {{ __('image :n', ['n' => $i + 1]) }}" class="relative size-full object-cover"
                                    loading="{{ $i === 0 ? 'eager' : 'lazy' }}" onload="this.previousElementSibling?.remove()">
                            </div>
                        @endforeach
                    @endif
                </div>
                @if (count($images) > 1)
                    <ul class="mt-3 flex gap-3">
                        @foreach ($images as $i => $src)
                            <li>
                                <button type="button" @click="active = {{ $i }}" :aria-pressed="(active === {{ $i }}).toString()"
                                    class="block size-20 overflow-hidden rounded-xl border-2" :class="active === {{ $i }} ? 'border-accent' : 'border-transparent opacity-70 hover:opacity-100'">
                                    <img src="{{ $src }}" alt="{{ __('Show image :n', ['n' => $i + 1]) }}" loading="lazy" class="size-full object-cover">
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Buy box --}}
            <div class="product-buy-panel" x-data="{
                    variants: @js($variants),
                    selected: @js($variants->first()['id'] ?? null),
                    qty: 1,
                    basePrice: @js(\App\Support\Money::usd($product->price_usd)),
                    baseStock: @js($product->stock),
                    get current() { return this.variants.find(v => v.id === this.selected) },
                    get price() { return this.current ? this.current.price : this.basePrice },
                    get stock() { return this.current ? this.current.stock : this.baseStock },
                    get max() { return this.stock === null ? {{ \App\Http\Requests\CheckoutRequest::MAX_QUANTITY }} : Math.min(this.stock, {{ \App\Http\Requests\CheckoutRequest::MAX_QUANTITY }}) },
                }">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($product->badge === 'bestseller')
                        <x-badge variant="dark">{{ __('Best seller') }}</x-badge>
                    @elseif ($product->badge === 'new')
                        <x-badge variant="clay">{{ __('New') }}</x-badge>
                    @endif
                    @if ($product->sold_count > 0)
                        <span class="text-sm text-muted">{{ trans_choice(':count sold', $product->sold_count, ['count' => number_format($product->sold_count)]) }}</span>
                    @endif
                </div>

                <h1 class="mt-4 font-display text-4xl leading-tight font-semibold tracking-tight sm:text-5xl">{{ $product->name }}</h1>
                <p class="mt-4 text-lg leading-relaxed text-muted">{{ $product->short_description }}</p>

                <div class="mt-7 flex items-baseline gap-3 border-t border-line pt-7">
                    <span class="font-display text-4xl font-semibold" x-text="price">{{ $variants->first()['price'] ?? \App\Support\Money::usd($product->price_usd) }}</span>
                    <span class="text-sm font-semibold text-muted">USD</span>
                </div>
                <p class="mt-2 text-sm font-medium" aria-live="polite">
                    <template x-if="stock === null"><span class="text-success-ink">{{ __('In stock — instant digital delivery') }}</span></template>
                    <template x-if="stock === 0"><span class="text-danger-ink">{{ __('Out of stock') }}</span></template>
                    <template x-if="stock !== null && stock > 0"><span class="text-warning-ink" x-text="@js(__('Only :count left', ['count' => '__N__'])).replace('__N__', stock)"></span></template>
                </p>

                <form method="GET" action="{{ route('checkout.create') }}" class="mt-7 space-y-7">
                    <input type="hidden" name="produk" value="{{ $product->slug }}">

                    @if ($variants->isNotEmpty())
                        <fieldset>
                            <legend class="text-sm font-semibold">{{ __('Package') }}</legend>
                            <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                                @foreach ($variants as $v)
                                    <label class="relative flex cursor-pointer items-center justify-between gap-3 rounded-xl border bg-surface px-4 py-3.5 has-[:checked]:border-accent has-[:checked]:ring-2 has-[:checked]:ring-accent/20 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-50 has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-accent border-line hover:border-ink/25">
                                        <input type="radio" name="varian" value="{{ $v['id'] }}" x-model.number="selected" class="sr-only" @checked($loop->first) @disabled($v['stock'] === 0)>
                                        <span class="font-semibold">{{ $v['label'] }}</span>
                                        <span class="text-sm text-muted">{{ $v['price'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    <div>
                        <label for="qty" class="block text-sm font-semibold">{{ __('Quantity') }}</label>
                        <div class="mt-3 inline-flex items-center rounded-xl border border-line bg-surface">
                            <button type="button" class="grid size-12 place-items-center text-muted hover:text-ink disabled:opacity-40" @click="qty = Math.max(1, qty - 1)" :disabled="qty <= 1">
                                <span class="sr-only">{{ __('Decrease quantity') }}</span><x-icon name="minus" class="size-4" />
                            </button>
                            <input id="qty" name="qty" type="number" min="1" :max="max" x-model.number="qty" @change="qty = Math.min(Math.max(1, qty || 1), max)"
                                class="h-12 w-14 border-x border-line bg-transparent text-center font-semibold [appearance:textfield] focus:outline-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button type="button" class="grid size-12 place-items-center text-muted hover:text-ink disabled:opacity-40" @click="qty = Math.min(max, qty + 1)" :disabled="qty >= max">
                                <span class="sr-only">{{ __('Increase quantity') }}</span><x-icon name="plus" class="size-4" />
                            </button>
                        </div>
                    </div>

                    <x-button type="submit" size="lg" class="w-full sm:w-auto sm:min-w-64" icon="shopping-bag" ::disabled="stock === 0">{{ __('Buy now') }}</x-button>
                </form>

                <ul class="mt-8 grid gap-3 border-t border-line pt-7 text-sm text-muted">
                    <li class="flex items-center gap-3"><x-icon name="zap" class="size-[18px] text-accent" /> {{ __('Delivered by email and on your order page') }}</li>
                    <li class="flex items-center gap-3"><x-icon name="shield-check" class="size-[18px] text-accent" /> {{ __('Fix-or-refund guarantee') }}</li>
                    <li class="flex items-center gap-3"><x-icon name="bitcoin" class="size-[18px] text-accent" /> {{ __('Pay with USDT (TRC20), TRX or BTC') }}</li>
                </ul>
            </div>
        </div>

        {{-- Tabs: Description / Terms / FAQ --}}
        <section class="mt-20" x-data="{ tab: 'description' }" aria-label="{{ __('Product details') }}">
            <div role="tablist" aria-label="{{ __('Product details') }}" class="flex gap-6 border-b border-line"
                @keydown.right.prevent="$focus.wrap().next(); $focus.focused().click()" @keydown.left.prevent="$focus.wrap().previous(); $focus.focused().click()">
                @foreach ($tabs as $key => $label)
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}"
                        :aria-selected="(tab === '{{ $key }}').toString()" :tabindex="tab === '{{ $key }}' ? 0 : -1" @click="tab = '{{ $key }}'"
                        class="-mb-px border-b-2 pb-3 text-[15px] font-semibold transition-colors"
                        :class="tab === '{{ $key }}' ? 'border-ink text-ink' : 'border-transparent text-muted hover:text-ink'">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="max-w-3xl pt-8">
                <div role="tabpanel" id="panel-description" aria-labelledby="tab-description" x-show="tab === 'description'" tabindex="0">
                    <div class="leading-relaxed whitespace-pre-line text-ink/90">{{ $t?->description ?: $product->short_description }}</div>
                </div>
                @isset($tabs['terms'])
                    <div role="tabpanel" id="panel-terms" aria-labelledby="tab-terms" x-show="tab === 'terms'" x-cloak tabindex="0">
                        <div class="leading-relaxed whitespace-pre-line text-ink/90">{{ $t->terms }}</div>
                    </div>
                @endisset
                @isset($tabs['faq'])
                    <div role="tabpanel" id="panel-faq" aria-labelledby="tab-faq" x-show="tab === 'faq'" x-cloak tabindex="0">
                        @include('partials.faq-list', ['items' => $productFaq])
                    </div>
                @endisset
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="mt-24" aria-labelledby="related-title">
                <h2 id="related-title" class="font-display text-3xl font-semibold tracking-tight">{{ __('You may also like') }}</h2>
                <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
