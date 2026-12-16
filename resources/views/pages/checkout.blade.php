@extends('layouts.app')

@php
    $unit = $variant?->price_usd ?? $product->price_usd;
    $total = bcmul((string) $unit, (string) $quantity, 2);
    $methodInfo = [
        'usdt' => __('Stablecoin, 1 USDT ≈ 1 USD. Lowest fees.'),
        'trx' => __('Native Tron coin. Fast and cheap.'),
        'btc' => __('Bitcoin network. Can take 10–60 minutes.'),
    ];
@endphp

@section('title', __('Checkout'))

@section('content')
    <div class="checkout-page mx-auto max-w-[1280px] px-5 pt-10 sm:px-8 lg:pt-14">
        <nav class="purchase-progress" aria-label="{{ __('Checkout') }}"><a href="{{ route('products.show', $product) }}"><x-icon name="check" class="size-3.5" />{{ __('Products') }}</a><span aria-current="step"><i></i>{{ __('Checkout') }}</span><span><i></i>{{ __('Payment') }}</span></nav>
        <h1 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">{{ __('Checkout') }}</h1>
        <p class="mt-2 text-muted">{{ __('Fill in your details and choose how you want to pay.') }}</p>

        @if ($errors->any())
            <div class="mt-8 flex gap-3 rounded-2xl border border-danger/30 bg-danger-soft p-4 text-sm text-danger-ink" role="alert">
                <x-icon name="circle-alert" class="size-5 shrink-0" />
                <div>
                    <p class="font-semibold">{{ __('Please check the form.') }}</p>
                    @foreach (collect(['product', 'variant', 'quantity'])->map(fn ($key) => $errors->first($key))->filter() as $message)
                        <p class="mt-1">{{ $message }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-10 grid items-start gap-10 lg:grid-cols-[1.5fr_1fr]" x-data="{ busy: false }" @submit="busy = true" novalidate>
            @csrf
            <input type="hidden" name="product" value="{{ $product->slug }}">
            <input type="hidden" name="variant" value="{{ $variant?->id }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">

            <div class="space-y-10">
                <fieldset class="checkout-panel rounded-2xl border border-line bg-surface p-6 sm:p-8">
                    <legend class="sr-only">{{ __('Your details') }}</legend>
                    <h2 class="text-lg font-semibold tracking-tight" aria-hidden="true">{{ __('Your details') }}</h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <x-input name="customer_name" :label="__('Full name')" autocomplete="name" required class="sm:col-span-2" />
                        <x-input name="email" type="email" :label="__('Email')" autocomplete="email" required :hint="__('Your order is sent here.')" />
                        <x-input name="contact" :label="__('WhatsApp / Telegram')" autocomplete="tel" required placeholder="+62… / @username" :hint="__('So we can reach you if needed.')" />
                        <x-input name="note" as="textarea" rows="3" :label="__('Note')" optional maxlength="500" class="sm:col-span-2" />
                    </div>
                </fieldset>

                <fieldset class="checkout-panel rounded-2xl border border-line bg-surface p-6 sm:p-8" @if ($errors->has('payment_method')) aria-describedby="pm-error" @endif>
                    <legend class="sr-only">{{ __('Payment method') }}</legend>
                    <h2 class="text-lg font-semibold tracking-tight" aria-hidden="true">{{ __('Payment method') }}</h2>

                    @if ($methods->isEmpty())
                        <p class="mt-5 rounded-xl bg-warning-soft p-4 text-sm text-warning-ink">{{ __('Payments are not set up yet. Please contact us to order.') }}</p>
                    @else
                        <div class="mt-6 grid gap-3 sm:grid-cols-3">
                            @foreach ($methods as $method)
                                <label class="group relative flex cursor-pointer flex-col gap-3 rounded-xl border border-line bg-canvas/50 p-4 hover:border-ink/25 has-[:checked]:border-accent has-[:checked]:bg-surface has-[:checked]:ring-2 has-[:checked]:ring-accent/20 has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-accent">
                                    <input type="radio" name="payment_method" value="{{ $method->code }}" class="peer sr-only" required @checked(old('payment_method', $methods->first()->code) === $method->code)>
                                    <span class="flex items-center justify-between">
                                        <x-coin :symbol="$method->isCrypto() ? $method->code : $method->type" class="size-9" />
                                        <span class="grid size-5 place-items-center rounded-full border border-line group-has-[:checked]:border-accent group-has-[:checked]:bg-accent" aria-hidden="true">
                                            <span class="size-2 rounded-full bg-white"></span>
                                        </span>
                                    </span>
                                    <span>
                                        <span class="block font-semibold">{{ $method->name }}</span>
                                        <span class="block text-xs font-semibold text-muted">{{ $method->isCrypto() ? $method->network : $method->typeLabel() }}</span>
                                    </span>
                                    <span class="text-xs leading-relaxed text-muted">{{ $method->isCrypto() ? ($methodInfo[$method->code] ?? '') : __('Pay in IDR and upload your transfer proof.') }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')
                            <p id="pm-error" class="mt-3 text-[13px] font-medium text-danger-ink">{{ $message }}</p>
                        @enderror
                    @endif
                </fieldset>
            </div>

            {{-- Order summary --}}
            <aside class="checkout-summary rounded-2xl border border-line bg-surface p-6 sm:p-8 lg:sticky lg:top-24" aria-labelledby="summary-title">
                <h2 id="summary-title" class="text-lg font-semibold tracking-tight">{{ __('Order summary') }}</h2>
                <div class="mt-6 flex gap-4">
                    <x-product-cover :product="$product" class="aspect-square w-20 shrink-0 rounded-xl border border-line" />
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $product->name }}</p>
                        @if ($variant)
                            <p class="text-sm text-muted">{{ $variant->label() }}</p>
                        @endif
                        <p class="mt-1 text-sm text-muted">{{ $quantity }} × {{ \App\Support\Money::usd($unit) }}</p>
                    </div>
                </div>
                <a href="{{ route('products.show', $product) }}" class="mt-3 inline-block text-sm font-semibold text-accent hover:text-accent-hover">{{ __('Change') }}</a>

                <dl class="mt-6 space-y-3 border-t border-line pt-6 text-[15px]">
                    <div class="flex justify-between"><dt class="text-muted">{{ __('Subtotal') }}</dt><dd>{{ \App\Support\Money::usd($total) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-muted">{{ __('Fee') }}</dt><dd>{{ \App\Support\Money::usd(0) }}</dd></div>
                    <div class="flex items-baseline justify-between border-t border-line pt-4">
                        <dt class="font-semibold">{{ __('Total') }}</dt>
                        <dd class="font-display text-3xl font-semibold">{{ \App\Support\Money::usd($total) }}</dd>
                    </div>
                </dl>
                <p class="mt-3 text-xs leading-relaxed text-muted">{{ __('The exact payment amount is shown on the next page and is valid for 60 minutes.') }}</p>

                <button type="submit" class="mt-6 inline-flex h-13 w-full items-center justify-center gap-2 rounded-xl bg-accent px-6 font-semibold text-white hover:bg-accent-hover disabled:opacity-60"
                    :disabled="busy" @disabled($methods->isEmpty())>
                    <svg x-show="busy" x-cloak class="size-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span x-text="busy ? @js(__('Creating order…')) : @js(__('Continue to payment'))">{{ __('Continue to payment') }}</span>
                </button>
            </aside>
        </form>
    </div>
@endsection
