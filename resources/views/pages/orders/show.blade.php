@extends('layouts.app')

@php
    $S = \App\Enums\OrderStatus::class;
    $status = $order->status;
@endphp

@section('title', __('Order').' '.$order->code)

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10 sm:px-8 lg:pt-14">
        <div class="flex flex-wrap items-center gap-3">
            <p class="text-sm font-semibold text-muted">{{ __('Order') }} <span class="font-mono text-ink">{{ $order->code }}</span></p>
            <x-badge :variant="$status->badge()" dot>{{ $status->label() }}</x-badge>
        </div>
        <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight sm:text-5xl">
            @switch($status)
                @case($S::AwaitingPayment) {{ __('Waiting for your payment') }} @break
                @case($S::AwaitingVerification) {{ __('We are checking your payment') }} @break
                @case($S::Paid) {{ __('Payment confirmed') }} @break
                @case($S::Completed) {{ __('Your order is ready') }} @break
                @case($S::Rejected) {{ __('Payment proof rejected') }} @break
                @default {{ __('Order expired') }}
            @endswitch
        </h1>

        <div class="mt-10 rounded-2xl border border-line bg-surface p-6 sm:p-8">
            <x-status-stepper :status="$status" />
        </div>

        {{-- What happens next --}}
        <div class="mt-6">
            @switch($status)
                @case($S::AwaitingPayment)
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-warning/40 bg-warning-soft p-5">
                        <p class="text-warning-ink">{{ __('Send :amount :coin before :time, then upload the proof.', ['amount' => $order->coinAmount(), 'coin' => $order->coin_symbol, 'time' => $order->expires_at->timezone(config('app.timezone'))->format('H:i')]) }}</p>
                        <x-button :href="route('payment.show', $order)" icon-right="arrow-right">{{ __('Continue payment') }}</x-button>
                    </div>
                    @break
                @case($S::AwaitingVerification)
                    <div class="flex gap-3 rounded-2xl border border-line bg-surface p-5">
                        <x-icon name="clock-3" class="size-5 shrink-0 text-warning-ink" />
                        <p class="text-muted">{{ __('We received your proof :time. Verification usually takes 5–30 minutes during operating hours. This page updates when you reload it.', ['time' => $order->proof_submitted_at?->diffForHumans()]) }}</p>
                    </div>
                    @break
                @case($S::Rejected)
                    <div class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-danger/30 bg-danger-soft p-5 text-danger-ink" role="alert">
                        <div class="flex gap-3">
                            <x-icon name="circle-x" class="size-5 shrink-0" />
                            <div>
                                <p class="font-semibold">{{ __('Reason') }}</p>
                                <p class="mt-1">{{ $order->rejected_reason }}</p>
                            </div>
                        </div>
                        <x-button :href="route('payment.show', $order)" variant="danger" icon="upload">{{ __('Upload proof again') }}</x-button>
                    </div>
                    @break
                @case($S::Paid)
                    <div class="flex gap-3 rounded-2xl border border-success/30 bg-success-soft p-5 text-success-ink">
                        <x-icon name="circle-check" class="size-5 shrink-0" />
                        <p>{{ __('Thanks! Your payment is confirmed. We are preparing your order and will send it to :email.', ['email' => $order->email]) }}</p>
                    </div>
                    @break
                @case($S::Completed)
                    <div class="rounded-2xl border border-success/30 bg-success-soft p-6">
                        <p class="flex items-center gap-2 font-semibold text-success-ink"><x-icon name="package-check" class="size-5" /> {{ __('Delivered') }}</p>
                        @if ($order->delivery_note)
                            <div class="mt-4 rounded-xl bg-surface p-5 leading-relaxed break-words whitespace-pre-line">{{ $order->delivery_note }}</div>
                        @endif
                        <p class="mt-4 text-sm text-success-ink">{{ __('A copy was also sent to :email.', ['email' => $order->email]) }}</p>
                    </div>
                    @break
                @default
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-line bg-surface p-5">
                        <p class="text-muted">{{ __('This order expired after 60 minutes. If you already paid, contact us with your order code and transfer receipt.') }}</p>
                        <x-button :href="route('products.index')" variant="secondary">{{ __('Order again') }}</x-button>
                    </div>
            @endswitch
        </div>

        <div class="mt-10 grid items-start gap-8 lg:grid-cols-[1.4fr_1fr]">
            <section class="rounded-2xl border border-line bg-surface p-6 sm:p-8" aria-labelledby="items-title">
                <h2 id="items-title" class="text-lg font-semibold tracking-tight">{{ __('Items') }}</h2>
                <ul class="mt-5 divide-y divide-line">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-4 py-4">
                            <div>
                                <p class="font-semibold">{{ $item->product_name }}</p>
                                <p class="text-sm text-muted">{{ collect([$item->variant_name, $item->quantity.' × '.\App\Support\Money::usd($item->unit_price_usd)])->filter()->implode(' · ') }}</p>
                            </div>
                            <p class="font-semibold">{{ \App\Support\Money::usd($item->line_total_usd) }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="flex items-baseline justify-between border-t border-line pt-4">
                    <span class="font-semibold">{{ __('Total') }}</span>
                    <span class="font-display text-2xl font-semibold">{{ \App\Support\Money::usd($order->total_usd) }}</span>
                </div>
            </section>

            <section class="rounded-2xl border border-line bg-surface p-6 sm:p-8" aria-labelledby="pay-info-title">
                <h2 id="pay-info-title" class="text-lg font-semibold tracking-tight">{{ __('Payment') }}</h2>
                <dl class="mt-5 space-y-4 text-[15px]">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-muted">{{ __('Method') }}</dt>
                        <dd class="flex items-center gap-2 font-semibold"><x-coin :symbol="$order->isCrypto() ? $order->paymentMethod->code : $order->payment_type" class="size-5" /> {{ $order->payment_method_name ?? $order->paymentMethod->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('Amount') }}</dt><dd class="font-mono font-semibold">{{ $order->coinAmount() }} {{ $order->coin_symbol }}</dd></div>
                    @if ($order->txid)
                        <div><dt class="text-muted">{{ $order->isCrypto() ? __('TXID / hash') : __('Transaction reference') }}</dt><dd class="mt-1 font-mono text-sm break-all">{{ $order->txid }}</dd></div>
                    @endif
                    <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('Ordered') }}</dt><dd>{{ $order->created_at->translatedFormat('j M Y, H:i') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-muted">{{ __('Email') }}</dt><dd class="truncate">{{ $order->email }}</dd></div>
                </dl>
            </section>
        </div>

        <p class="mt-10 text-sm text-muted">
            {{ __('Questions about this order?') }}
            @if ($url = \App\Models\Setting::telegramUrl())
                <a href="{{ $url }}" target="_blank" rel="noopener" class="font-semibold text-accent hover:text-accent-hover">Telegram</a>
            @endif
            @if ($url = \App\Models\Setting::whatsappUrl())
                · <a href="{{ $url }}" target="_blank" rel="noopener" class="font-semibold text-accent hover:text-accent-hover">WhatsApp</a>
            @endif
        </p>
    </div>
@endsection
