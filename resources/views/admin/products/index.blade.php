@extends('layouts.admin')

@section('title', __('Products'))

@section('content')
    @include('admin.partials.header', ['title' => __('Products'), 'action' => ['label' => __('Add product'), 'href' => route('admin.products.create')]])

    <form method="GET" class="mb-6 flex gap-3" role="search">
        <label class="relative flex-1">
            <span class="sr-only">{{ __('Search products') }}</span>
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('Search products…') }}" class="h-11 w-full rounded-xl border border-line bg-surface pr-4 pl-12 focus:border-accent focus:ring-2 focus:ring-accent/20 focus:outline-none">
        </label>
        <x-button type="submit" variant="dark">{{ __('Search') }}</x-button>
    </form>

    @if ($products->isEmpty())
        @include('partials.empty-state', ['icon' => 'boxes', 'title' => __('No products yet'), 'action' => ['label' => __('Add product'), 'href' => route('admin.products.create')]])
    @else
        <div class="overflow-hidden rounded-2xl border border-line bg-surface">
            <ul class="divide-y divide-line">
                @foreach ($products as $product)
                    <li class="flex flex-wrap items-center gap-4 px-5 py-4">
                        <x-product-cover :product="$product" class="aspect-[4/3] w-20 shrink-0 rounded-lg border border-line" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold hover:text-accent">{{ $product->name ?? $product->slug }}</a>
                            <p class="text-sm text-muted">{{ $product->category?->name ?? __('No category') }} · {{ \App\Support\Money::usd($product->startingPrice()) }} · {{ trans_choice(':count sold', $product->sold_count, ['count' => $product->sold_count]) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @unless ($product->is_active)<x-badge>{{ __('Hidden') }}</x-badge>@endunless
                            @if ($product->isOutOfStock())<x-badge variant="danger">{{ __('Out of stock') }}</x-badge>@endif
                            <x-button :href="route('admin.products.edit', $product)" variant="secondary" size="sm" icon="pencil">{{ __('Edit') }}</x-button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    @endif
@endsection
