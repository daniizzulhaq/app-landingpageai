@extends('layouts.admin')

@section('title', $method->name)

@section('content')
    <a href="{{ route('admin.payment-methods.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink"><x-icon name="arrow-left" class="size-4" /> {{ __('Payment methods') }}</a>
    <div class="mt-4">@include('admin.partials.header', ['title' => $method->name])</div>

    <form method="POST" action="{{ route('admin.payment-methods.update', $method) }}" enctype="multipart/form-data" class="max-w-2xl space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6">
        @csrf
        @method('PUT')
        <div class="grid gap-5 sm:grid-cols-2">
            <x-input name="name" :label="__('Name')" :value="$method->name" required />
            <x-input name="network" :label="__('Network')" :value="$method->network" required />
        </div>
        <x-input name="wallet_address" :label="__('Wallet address')" :value="$method->wallet_address" input-class="font-mono" autocomplete="off" spellcheck="false"
            :hint="$method->code === 'btc' ? __('Bitcoin address (bc1…, 1… or 3…).') : __('Tron address starting with T. USDT TRC20 and TRX use the same kind of address.')" />
        <x-input name="usd_rate" type="number" step="0.00000001" min="0" :label="__('USD rate')" :value="$method->usd_rate" required
            :hint="__('USD value of 1 :coin. Used to work out how much the buyer sends. Update it when the market moves.', ['coin' => $method->symbol])" />

        <div class="flex items-start gap-5">
            @if ($method->qrImageUrl())
                <img src="{{ $method->qrImageUrl() }}" alt="{{ __('Current QR image') }}" class="size-28 rounded-xl border border-line bg-white p-1">
            @elseif ($method->wallet_address)
                <img src="{{ \App\Support\Qr::dataUri($method->wallet_address) }}" alt="{{ __('Generated QR code') }}" class="size-28 rounded-xl border border-line bg-white p-1">
            @endif
            <div class="flex-1 space-y-2">
                <x-input name="qr_image" type="file" accept="image/jpeg,image/png,image/webp" :label="__('QR image')" :hint="__('Optional. Without an upload a QR code is made from the address.')" class="[&_input]:h-auto [&_input]:py-2.5" />
                @if ($method->qr_image)
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remove_qr" value="1" class="size-4"> {{ __('Remove uploaded QR') }}</label>
                @endif
            </div>
        </div>

        @include('admin.partials.toggle', ['name' => 'is_active', 'label' => __('Active'), 'checked' => $method->is_active])
        <x-button type="submit" icon="check">{{ __('Save') }}</x-button>
    </form>
@endsection
