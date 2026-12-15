@props(['product', 'featured' => false])
@php
    $outOfStock = $product->isOutOfStock();
    $url = route('products.show', $product);
    $buyUrl = $product->variants->isEmpty() ? route('checkout.create', ['produk' => $product->slug]) : $url;
@endphp
<article {{ $attributes->class('shop-product group') }}>
    <div class="product-image-wrap">
        <x-product-cover :product="$product" @class(['aspect-[4/3]', 'opacity-60' => $outOfStock]) />
        @if ($outOfStock)<span class="product-tag">{{ __('Out of stock') }}</span>
        @elseif ($product->badge === 'bestseller')<span class="product-tag"><x-icon name="flame" class="size-3.5" />{{ __('Best seller') }}</span>
        @elseif ($product->badge === 'new')<span class="product-tag">{{ __('New') }}</span>@endif
        <a href="{{ $url }}" class="product-open" aria-label="{{ $product->name }}"><x-icon name="plus" class="size-5" /></a>
    </div>
    <div class="product-info">
        <p class="product-category">{{ $product->category?->name ?? __('Prompt pack') }}</p>
        <h3><a href="{{ $url }}">{{ $product->name }}</a></h3>
        <p class="product-description">{{ $product->short_description }}</p>
        <div class="product-price-row">
            <span class="product-price">@if ($product->hasPriceRange())<small>{{ __('From') }}</small> @endif{{ \App\Support\Money::usd($product->startingPrice()) }} <small>USD</small></span>
            @if ($outOfStock)<span class="text-sm text-muted">{{ __('Sold out') }}</span>
            @else<a href="{{ $buyUrl }}" class="product-buy">{{ __('Buy') }}<x-icon name="plus" class="size-4" /><span class="sr-only">{{ $product->name }}</span></a>@endif
        </div>
        @if ($featured && $product->sold_count > 0)<p class="mt-2 text-xs text-muted">{{ trans_choice(':count sold', $product->sold_count, ['count' => number_format($product->sold_count)]) }}</p>@endif
    </div>
</article>
