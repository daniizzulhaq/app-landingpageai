@extends('layouts.app')

@section('title', __('Track order'))

@section('content')
    <div class="order-track-page mx-auto max-w-[1280px] px-5 pt-12 sm:px-8 lg:pt-20">
        <div class="grid gap-12 lg:grid-cols-[1fr_1fr]">
            <div>
                <p class="text-xs font-semibold tracking-[0.18em] text-muted uppercase">{{ __('Track order') }}</p>
                <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight sm:text-5xl">{{ __('Where is my order?') }}</h1>
                <p class="mt-4 max-w-md text-lg leading-relaxed text-muted">{{ __('Enter your order code and the email you used at checkout. The code starts with :prefix- and is on your payment page.', ['prefix' => config('shop.order_prefix')]) }}</p>
                <div class="tracking-art" aria-hidden="true"><div class="tracking-orbit"></div><div class="tracking-parcel"><x-icon name="package-check" class="size-14" /></div><span class="tracking-stamp"><x-icon name="mail-check" class="size-6" /></span><span class="tracking-spark">✳</span></div>
            </div>

            <form method="POST" action="{{ route('orders.lookup') }}" class="space-y-5 rounded-2xl border border-line bg-surface p-6 sm:p-8" x-data="{ busy: false }" @submit="busy = true" novalidate>
                @csrf
                <x-input name="code" :label="__('Order code')" :value="$code" required placeholder="{{ config('shop.order_prefix') }}-XXXXXXXX" autocomplete="off" input-class="font-mono uppercase" maxlength="20" />
                <x-input name="email" type="email" :label="__('Email')" required autocomplete="email" />
                <x-button type="submit" size="lg" class="w-full" icon="search" ::disabled="busy">{{ __('Check order') }}</x-button>
            </form>
        </div>
    </div>
@endsection
