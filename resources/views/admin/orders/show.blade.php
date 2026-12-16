@extends('layouts.admin')

@php($S = \App\Enums\OrderStatus::class)

@section('title', __('Order').' '.$order->code)

@section('content')
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink"><x-icon name="arrow-left" class="size-4" /> {{ __('Orders') }}</a>

    <div class="mt-4 mb-8 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="font-mono text-2xl font-bold">{{ $order->code }}</h1>
            <x-badge :variant="$order->status->badge()" dot>{{ $order->status->label() }}</x-badge>
        </div>

        @if ($order->status === $S::AwaitingVerification)
            <div class="flex flex-wrap gap-3" x-data>
                <x-button variant="danger" icon="x" @click="$dispatch('open-modal', 'reject')">{{ __('Reject') }}</x-button>
                <x-button variant="success" icon="check" @click="$dispatch('open-modal', 'approve')">{{ __('Approve payment') }}</x-button>
            </div>
        @elseif ($order->status === $S::Paid)
            <x-button variant="success" icon="package-check" x-data @click="$dispatch('open-modal', 'complete')">{{ __('Mark as completed') }}</x-button>
        @endif
    </div>

    <div class="mb-6 rounded-2xl border border-line bg-surface p-6">
        <x-status-stepper :status="$order->status" />
    </div>

    @if ($order->status === $S::Rejected)
        <div class="mb-6 rounded-2xl border border-danger/30 bg-danger-soft p-4 text-sm text-danger-ink">
            <strong>{{ __('Rejection reason') }}:</strong> {{ $order->rejected_reason }}
        </div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-[1.2fr_1fr]">
        <div class="space-y-6">
            {{-- Payment proof --}}
            <section class="rounded-2xl border border-line bg-surface p-6" aria-labelledby="proof-title">
                <h2 id="proof-title" class="font-semibold">{{ __('Payment proof') }}</h2>
                @if ($order->proofUrl())
                    <button type="button" x-data @click="$dispatch('open-modal', 'proof')" class="group relative mt-4 block w-full overflow-hidden rounded-xl border border-line bg-canvas">
                        <img src="{{ $order->proofUrl() }}" alt="{{ __('Payment proof for :code', ['code' => $order->code]) }}" class="max-h-96 w-full object-contain" loading="lazy">
                        <span class="absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-lg bg-ink/80 px-2.5 py-1.5 text-xs font-semibold text-white">
                            <x-icon name="zoom-in" class="size-4" /> {{ __('Click to zoom') }}
                        </span>
                    </button>
                    <x-modal name="proof" :title="__('Payment proof')" max-width="max-w-4xl">
                        <img src="{{ $order->proofUrl() }}" alt="{{ __('Payment proof for :code', ['code' => $order->code]) }}" class="max-h-[75vh] w-full object-contain">
                        <a href="{{ $order->proofUrl() }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-accent">{{ __('Open original') }} <x-icon name="external-link" class="size-3.5" /></a>
                    </x-modal>
                @else
                    <p class="mt-3 text-muted">{{ __('No proof uploaded yet.') }}</p>
                @endif

                @if ($order->txid)
                    <dl class="mt-5 space-y-1">
                        <dt class="text-sm text-muted">{{ $order->isCrypto() ? __('TXID / hash') : __('Transaction reference') }}</dt>
                        <dd class="font-mono text-sm break-all">{{ $order->txid }}</dd>
                    </dl>
                    <x-button :href="$order->explorerUrl()" variant="secondary" size="sm" icon-right="external-link" class="mt-3" target="_blank" rel="noopener noreferrer">
                        {{ __('Check on explorer') }}
                    </x-button>
                @endif
                @if ($order->payment_note)
                    <p class="mt-4 rounded-xl bg-canvas p-3 text-sm"><strong>{{ __('Buyer note') }}:</strong> {{ $order->payment_note }}</p>
                @endif
            </section>

            {{-- Items --}}
            <section class="rounded-2xl border border-line bg-surface p-6" aria-labelledby="items-title">
                <h2 id="items-title" class="font-semibold">{{ __('Items') }}</h2>
                <ul class="mt-3 divide-y divide-line">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-4 py-3">
                            <span>
                                <span class="block font-medium">{{ $item->product_name }}</span>
                                <span class="block text-sm text-muted">{{ collect([$item->variant_name, $item->quantity.' × '.\App\Support\Money::usd($item->unit_price_usd)])->filter()->implode(' · ') }}</span>
                            </span>
                            <span class="font-semibold">{{ \App\Support\Money::usd($item->line_total_usd) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="flex justify-between border-t border-line pt-3 font-semibold"><span>{{ __('Total') }}</span><span>{{ \App\Support\Money::usd($order->total_usd) }}</span></div>
            </section>

            @if ($order->delivery_note)
                <section class="rounded-2xl border border-success/30 bg-success-soft p-6">
                    <h2 class="font-semibold text-success-ink">{{ __('Delivered content') }}</h2>
                    <p class="mt-3 text-sm whitespace-pre-line">{{ $order->delivery_note }}</p>
                </section>
            @endif
        </div>

        <div class="space-y-6">
            <section class="rounded-2xl border border-line bg-surface p-6" aria-labelledby="buyer-title">
                <h2 id="buyer-title" class="font-semibold">{{ __('Buyer') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-muted">{{ __('Full name') }}</dt><dd class="font-medium">{{ $order->customer_name }}</dd></div>
                    <div><dt class="text-muted">{{ __('Email') }}</dt><dd class="font-medium break-all"><a href="mailto:{{ $order->email }}" class="text-accent">{{ $order->email }}</a></dd></div>
                    <div><dt class="text-muted">{{ __('WhatsApp / Telegram') }}</dt><dd class="font-medium">{{ $order->contact }}</dd></div>
                    <div><dt class="text-muted">{{ __('Language') }}</dt><dd class="font-medium">{{ \App\Support\Locales::all()[$order->locale]['name'] ?? $order->locale }}</dd></div>
                    @if ($order->note)
                        <div><dt class="text-muted">{{ __('Note') }}</dt><dd class="whitespace-pre-line">{{ $order->note }}</dd></div>
                    @endif
                </dl>
            </section>

            <section class="rounded-2xl border border-line bg-surface p-6" aria-labelledby="pay-title">
                <h2 id="pay-title" class="font-semibold">{{ __('Payment') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3"><dt class="text-muted">{{ __('Method') }}</dt>
                        <dd class="flex items-center gap-2 font-medium"><x-coin :symbol="$order->isCrypto() ? $order->paymentMethod->code : $order->payment_type" class="size-5" /> {{ $order->payment_method_name ?? $order->paymentMethod->name }} · {{ $order->isCrypto() ? $order->network : $order->paymentMethod->typeLabel() }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('Expected amount') }}</dt><dd class="font-mono font-bold">{{ $order->coinAmount() }} {{ $order->coin_symbol }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('Rate used') }}</dt><dd>@if ($order->isCrypto()) 1 {{ $order->coin_symbol }} = {{ \App\Support\Money::usd($order->usd_rate) }} @else 1 USD = Rp{{ number_format((float) $order->idr_per_usd, 2, ',', '.') }} @endif</dd></div>
                    @if ($order->payment_account_name)<div><dt class="text-muted">{{ __('Account holder / merchant name') }}</dt><dd>{{ $order->payment_account_name }}</dd></div>@endif
                    @if ($order->wallet_address)<div><dt class="text-muted">{{ $order->isCrypto() ? __('Wallet address') : __('Account / e-wallet number') }}</dt><dd class="font-mono text-xs break-all">{{ $order->wallet_address }}</dd></div>@endif
                    <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('Ordered') }}</dt><dd>{{ $order->created_at->format('Y-m-d H:i') }}</dd></div>
                    @if ($order->proof_submitted_at)
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('Proof sent') }}</dt><dd>{{ $order->proof_submitted_at->format('Y-m-d H:i') }}</dd></div>
                    @endif
                    @if ($order->paid_at)
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('Paid') }}</dt><dd>{{ $order->paid_at->format('Y-m-d H:i') }}</dd></div>
                    @endif
                    @if ($order->completed_at)
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('Completed') }}</dt><dd>{{ $order->completed_at->format('Y-m-d H:i') }}</dd></div>
                    @endif
                </dl>
                <p class="mt-4 rounded-xl bg-warning-soft p-3 text-xs text-warning-ink">{{ $order->isCrypto() ? __('Before approving, check on the explorer that exactly this amount arrived at this address.') : __('Before approving, check your bank, e-wallet or merchant account to confirm the exact amount was received.') }}</p>
            </section>
        </div>
    </div>

    {{-- Dialogs --}}
    @if ($order->status === $S::AwaitingVerification)
        <x-modal name="approve" :title="__('Approve this payment?')">
            <p class="text-muted">{{ $order->isCrypto() ? __('Confirm that :amount :coin arrived at your wallet. The order becomes Paid and stock is updated.', ['amount' => $order->coinAmount(), 'coin' => $order->coin_symbol]) : __('Confirm that :amount IDR was received. The order becomes Paid and stock is updated.', ['amount' => $order->coinAmount()]) }}</p>
            <form method="POST" action="{{ route('admin.orders.approve', $order) }}" class="mt-6 flex justify-end gap-3">
                @csrf
                <x-button variant="secondary" x-on:click="$dispatch('close-modal', 'approve')">{{ __('Cancel') }}</x-button>
                <x-button type="submit" variant="success" icon="check">{{ __('Yes, approve') }}</x-button>
            </form>
        </x-modal>

        <x-modal name="reject" :title="__('Reject payment')" :show="$errors->reject->isNotEmpty()">
            <form method="POST" action="{{ route('admin.orders.reject', $order) }}" class="space-y-5">
                @csrf
                <x-input name="reason" as="textarea" rows="3" error-bag="reject" :label="__('Reason')" required maxlength="255"
                    :hint="__('The buyer sees this and can upload a new proof.')" :placeholder="__('e.g. Amount received is 24.00 USDT, expected 25.03 USDT.')" />
                <div class="flex justify-end gap-3">
                    <x-button variant="secondary" x-on:click="$dispatch('close-modal', 'reject')">{{ __('Cancel') }}</x-button>
                    <x-button type="submit" variant="danger" icon="x">{{ __('Reject') }}</x-button>
                </div>
            </form>
        </x-modal>
    @endif

    @if ($order->status === $S::Paid)
        <x-modal name="complete" :title="__('Deliver the order')" :show="$errors->complete->isNotEmpty()" max-width="max-w-2xl">
            <form method="POST" action="{{ route('admin.orders.complete', $order) }}" class="space-y-5">
                @csrf
                <x-input name="delivery_note" as="textarea" rows="7" error-bag="complete" :label="__('Delivery')" required
                    :hint="__('Download link, access instructions or the content itself. The buyer sees this on the order page.')" />
                <div class="flex justify-end gap-3">
                    <x-button variant="secondary" x-on:click="$dispatch('close-modal', 'complete')">{{ __('Cancel') }}</x-button>
                    <x-button type="submit" variant="success" icon="package-check">{{ __('Mark as completed') }}</x-button>
                </div>
            </form>
        </x-modal>
    @endif
@endsection
