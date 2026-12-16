@extends('layouts.app')

@php
    $rejected = $order->status === \App\Enums\OrderStatus::Rejected;
    $expired = $order->status === \App\Enums\OrderStatus::Expired;
    $crypto = $order->isCrypto();
    $networkBadge = ['usdt' => 'TRC20', 'trx' => 'Tron', 'btc' => 'Bitcoin'][$order->paymentMethod->code] ?? $order->network;
@endphp

@section('title', __('Payment').' '.$order->code)

@section('content')
    <div class="payment-page mx-auto max-w-[1280px] px-5 pt-10 sm:px-8 lg:pt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-muted">{{ __('Order') }} <span class="font-mono text-ink">{{ $order->code }}</span></p>
                <h1 class="mt-1 font-display text-4xl font-semibold tracking-tight sm:text-5xl">{{ __('Complete your payment') }}</h1>
            </div>
            <a href="{{ route('orders.show', $order) }}" class="text-sm font-semibold text-accent hover:text-accent-hover">{{ __('View order status') }}</a>
        </div>

        @if ($expired)
            <div class="mt-10 rounded-2xl border border-line bg-surface p-8 text-center">
                <x-icon name="timer-off" class="mx-auto size-10 text-muted" />
                <h2 class="mt-4 text-xl font-semibold">{{ __('The payment time has run out') }}</h2>
                <p class="mx-auto mt-2 max-w-md text-muted">{{ __('This order expired after 60 minutes. If you already paid, contact us with your order code and transfer receipt.') }}</p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <x-button :href="route('products.index')">{{ __('Order again') }}</x-button>
                    @if ($url = \App\Models\Setting::telegramUrl())
                        <x-button :href="$url" variant="secondary" icon="send" target="_blank" rel="noopener">{{ __('Contact us') }}</x-button>
                    @endif
                </div>
            </div>
        @else
            @if ($rejected)
                <div class="mt-8 flex gap-3 rounded-2xl border border-danger/30 bg-danger-soft p-5 text-danger-ink" role="alert">
                    <x-icon name="circle-x" class="size-5 shrink-0" />
                    <div>
                        <p class="font-semibold">{{ __('Your previous proof was rejected') }}</p>
                        <p class="mt-1 text-sm">{{ $order->rejected_reason }}</p>
                        <p class="mt-1 text-sm">{{ __('Upload a new proof below.') }}</p>
                    </div>
                </div>
            @endif

            <div class="mt-10 grid items-start gap-8 lg:grid-cols-[1fr_1fr]">
                {{-- Amount + wallet --}}
                <section class="rounded-2xl border border-line bg-surface" aria-labelledby="pay-title"
                    x-data="{
                        deadline: {{ $order->expires_at->getTimestampMs() }},
                        left: 0,
                        expired: false,
                        tick() { this.left = Math.max(0, this.deadline - Date.now()); if (this.left === 0 && ! this.expired && @js(! $rejected)) { this.expired = true; setTimeout(() => location.reload(), 1500); } },
                        get mmss() { const s = Math.floor(this.left / 1000); return String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0'); },
                        copy(text, message) {
                            const done = () => $store.toast.show(message);
                            navigator.clipboard ? navigator.clipboard.writeText(text).then(done, () => this.fallbackCopy(text, done)) : this.fallbackCopy(text, done);
                        },
                        fallbackCopy(text, done) { const t = document.createElement('textarea'); t.value = text; document.body.append(t); t.select(); document.execCommand('copy'); t.remove(); done(); },
                    }"
                    x-init="tick(); setInterval(() => tick(), 1000)">
                    @unless ($rejected)
                        <div class="flex items-center justify-between gap-4 rounded-t-2xl border-b border-line bg-warning-soft px-6 py-4">
                            <span class="flex items-center gap-2 text-sm font-semibold text-warning-ink"><x-icon name="timer" class="size-[18px]" /> {{ __('Pay before the timer ends') }}</span>
                            <span class="font-mono text-2xl font-bold text-ink tabular-nums" role="timer" aria-live="off" x-text="mmss">60:00</span>
                        </div>
                    @endunless

                    <div class="p-6 sm:p-8">
                        <h2 id="pay-title" class="text-sm font-semibold text-muted">{{ __('Send exactly') }}</h2>
                        <div class="mt-2 flex flex-wrap items-center gap-3">
                            <p class="font-display text-4xl font-semibold tracking-tight tabular-nums sm:text-5xl">{{ $order->coinAmount() }} <span class="text-2xl text-muted">{{ $order->coin_symbol }}</span></p>
                            <x-button size="sm" variant="secondary" icon="copy" @click="copy({{ \Illuminate\Support\Js::from($order->coinAmount()) }}, {{ \Illuminate\Support\Js::from(__('Amount copied')) }})">{{ __('Copy amount') }}</x-button>
                        </div>
                        <p class="mt-2 text-sm text-muted">≈ {{ \App\Support\Money::usd($order->total_usd) }} · {{ __('The last digits identify your order. Do not round the amount.') }}</p>

                        <div @class(['mt-8 grid gap-6', 'sm:grid-cols-[auto_1fr]' => (bool) $qr])>
                            @if ($qr)
                                <a href="{{ $qr }}" target="_blank" rel="noopener" class="self-start" aria-label="{{ __('Open payment QR') }}">
                                    <img src="{{ $qr }}" alt="{{ __('Payment QR code') }}" class="size-40 rounded-xl border border-line bg-white p-1 object-contain" width="160" height="160">
                                </a>
                            @endif
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-coin :symbol="$crypto ? $order->paymentMethod->code : $order->payment_type" class="size-6" />
                                    <span class="font-semibold">{{ $order->payment_method_name ?? $order->paymentMethod->name }}</span>
                                    <x-badge variant="dark">{{ $crypto ? $networkBadge : $order->paymentMethod->typeLabel() }}</x-badge>
                                </div>
                                @if ($order->payment_account_name)
                                    <p class="mt-4 text-sm font-semibold text-muted">{{ __('Account holder / merchant name') }}</p>
                                    <p class="mt-1 font-semibold">{{ $order->payment_account_name }}</p>
                                @endif
                                @if ($order->wallet_address)
                                    <p class="mt-4 text-sm font-semibold text-muted">{{ $crypto ? __('Wallet address') : __('Account / e-wallet number') }}</p>
                                    <p class="mt-1 font-mono text-[15px] break-all text-ink">{{ $order->wallet_address }}</p>
                                    <x-button size="sm" class="mt-3" icon="copy" @click="copy({{ \Illuminate\Support\Js::from($order->wallet_address) }}, {{ \Illuminate\Support\Js::from($crypto ? __('Address copied') : __('Account number copied')) }})">{{ $crypto ? __('Copy address') : __('Copy account number') }}</x-button>
                                @endif
                            </div>
                        </div>

                        @if ($order->payment_instructions)
                            <p class="mt-6 whitespace-pre-line rounded-xl bg-canvas p-4 text-sm">{{ $order->payment_instructions }}</p>
                        @endif
                        @if ($crypto)
                            <div class="mt-8 flex gap-3 rounded-xl border border-danger/30 bg-danger-soft p-4 text-sm text-danger-ink" role="note">
                                <x-icon name="triangle-alert" class="size-5 shrink-0" />
                                <p><strong>{{ __('Send only through the :network network.', ['network' => $networkBadge]) }}</strong> {{ __('Wrong network, funds cannot be recovered.') }}</p>
                            </div>
                        @else
                            <p class="mt-6 rounded-xl bg-warning-soft p-4 text-sm text-warning-ink">{{ __('Check the recipient name and send the exact IDR amount, then upload your transfer proof.') }}</p>
                        @endif
                    </div>
                </section>

                {{-- Proof upload --}}
                <section class="rounded-2xl border border-line bg-surface p-6 sm:p-8" aria-labelledby="proof-title">
                    <h2 id="proof-title" class="text-lg font-semibold tracking-tight">{{ __('Upload payment proof') }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ $crypto ? __('After sending, upload a screenshot of the transfer and paste the TXID.') : __('After paying, upload your transfer receipt. A transaction reference is optional.') }}</p>

                    <form method="POST" action="{{ route('payment.store', $order) }}" enctype="multipart/form-data" class="mt-6 space-y-5" novalidate
                        x-data="{
                            preview: null, fileName: '', fileError: '', dragging: false, busy: false,
                            maxBytes: 5 * 1024 * 1024,
                            take(file) {
                                this.fileError = '';
                                if (! file) return;
                                if (! ['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) { this.fileError = @js(__('Upload a JPG, PNG or WEBP image.')); return this.clear(); }
                                if (file.size > this.maxBytes) { this.fileError = @js(__('The image is larger than 5 MB.')); return this.clear(); }
                                const dt = new DataTransfer(); dt.items.add(file); this.$refs.file.files = dt.files;
                                this.fileName = file.name + ' · ' + (file.size / 1024 / 1024).toFixed(2) + ' MB';
                                if (this.preview) URL.revokeObjectURL(this.preview);
                                this.preview = URL.createObjectURL(file);
                            },
                            clear() { this.$refs.file.value = ''; this.preview = null; this.fileName = ''; },
                        }"
                        @submit="if (! $refs.file.files.length) { $event.preventDefault(); fileError = @js(__('Choose an image of your transfer.')); } else { busy = true }">
                        @csrf

                        <div>
                            <span class="text-sm font-semibold" id="proof-label">{{ __('Transfer proof') }}</span>
                            <label for="proof"
                                class="mt-1.5 flex min-h-44 cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-8 text-center transition-colors has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-accent"
                                :class="dragging ? 'border-accent bg-accent-soft' : ({{ $errors->has('proof') ? 'true' : 'false' }} || fileError ? 'border-danger bg-danger-soft/40' : 'border-line bg-canvas/50 hover:border-ink/30')"
                                @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false"
                                @drop.prevent="dragging = false; take($event.dataTransfer.files[0])">
                                <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" x-ref="file" required
                                    aria-labelledby="proof-label" aria-describedby="proof-hint{{ $errors->has('proof') ? ' proof-error' : '' }}" @change="take($event.target.files[0])">
                                <template x-if="preview">
                                    <img :src="preview" alt="{{ __('Preview of the selected image') }}" class="max-h-56 rounded-lg object-contain">
                                </template>
                                <template x-if="! preview">
                                    <span class="flex flex-col items-center">
                                        <x-icon name="image-up" class="size-8 text-muted" />
                                        <span class="mt-3 font-semibold">{{ __('Drag an image here or click to choose') }}</span>
                                    </span>
                                </template>
                                <span class="mt-3 text-sm text-muted" id="proof-hint" x-text="fileName || @js(__('JPG, PNG or WEBP, max 5 MB'))">{{ __('JPG, PNG or WEBP, max 5 MB') }}</span>
                            </label>
                            <button type="button" x-show="preview" x-cloak @click="clear()" class="mt-2 text-sm font-semibold text-muted hover:text-ink">{{ __('Remove image') }}</button>
                            <p class="mt-1.5 text-[13px] font-medium text-danger-ink" x-show="fileError" x-text="fileError" x-cloak></p>
                            @error('proof')
                                <p id="proof-error" class="mt-1.5 text-[13px] font-medium text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($crypto)
                            <x-input name="txid" :label="__('TXID / hash')" required autocomplete="off" spellcheck="false" input-class="font-mono"
                                :hint="__('64 characters. Find it in your wallet’s transaction details.')" />
                        @else
                            <x-input name="txid" :label="__('Transaction reference')" optional maxlength="100" autocomplete="off" />
                        @endif
                        <x-input name="payment_note" as="textarea" rows="2" :label="__('Note')" optional maxlength="500" />

                        <button type="submit" class="inline-flex h-13 w-full items-center justify-center gap-2 rounded-xl bg-accent px-6 font-semibold text-white hover:bg-accent-hover disabled:opacity-60" :disabled="busy">
                            <svg x-show="busy" x-cloak class="size-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                            <x-icon name="upload" class="size-5" x-show="! busy" />
                            <span x-text="busy ? @js(__('Sending…')) : @js(__('Send payment proof'))">{{ __('Send payment proof') }}</span>
                        </button>
                    </form>
                </section>
            </div>
        @endif
    </div>
@endsection
