@extends('layouts.admin')

@php($heading = $method->exists ? $method->name : __('Add payment method'))
@section('title', $heading)

@section('content')
    <a href="{{ route('admin.payment-methods.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink"><x-icon name="arrow-left" class="size-4" /> {{ __('Payment methods') }}</a>
    <div class="mt-4">@include('admin.partials.header', ['title' => $heading])</div>

    <form method="POST" action="{{ $method->exists ? route('admin.payment-methods.update', $method) : route('admin.payment-methods.store') }}" enctype="multipart/form-data"
        class="max-w-2xl space-y-5 rounded-2xl border border-line bg-surface p-5 sm:p-6" x-data="{ type: @js(old('type', $method->type)) }">
        @csrf
        @if ($method->exists) @method('PUT') @endif
        <x-input name="type" as="select" :label="__('Payment type')" x-model="type" :disabled="$method->exists">
            @foreach (['bank' => __('Bank transfer'), 'ewallet' => __('E-wallet'), 'qris' => 'QRIS', 'crypto' => __('Crypto')] as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $method->type) === $value)>{{ $label }}</option>
            @endforeach
        </x-input>
        <div>
            <x-input name="name" :label="__('Name')" :value="$method->name" required maxlength="40" :hint="__('For example: BCA, DANA, GoPay, or QRIS.')" />
        </div>

        <div x-show="type === 'crypto'" class="space-y-5">
            <x-input name="code" :label="__('Code')" :value="$method->code" :readonly="$method->exists" maxlength="40" pattern="[a-z0-9_-]+" :hint="__('Unique code using lowercase letters, numbers, hyphens or underscores.')" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="symbol" :label="__('Currency symbol')" :value="$method->isCrypto() ? $method->symbol : ''" maxlength="12" x-bind:required="type === 'crypto'" />
                <x-input name="network" :label="__('Network')" :value="$method->isCrypto() ? $method->network : ''" maxlength="40" x-bind:required="type === 'crypto'" />
                <x-input name="decimals" type="number" min="0" max="8" :label="__('Decimal places')" :value="$method->decimals ?? 2" x-bind:required="type === 'crypto'" />
                <x-input name="usd_rate" type="number" step="0.00000001" min="0.00000001" :label="__('USD rate')" :value="$method->usd_rate" x-bind:required="type === 'crypto'" :hint="__('USD value of one unit of this currency.')" />
            </div>
            <x-input name="explorer_url" :label="__('Explorer URL')" :value="$method->explorer_url" optional :hint="__('Optional transaction link. Use {txid} where the transaction hash belongs.')" />
        </div>

        <div x-show="type !== 'crypto'" class="space-y-5">
            <x-input name="account_name" :label="__('Account holder / merchant name')" :value="$method->account_name" maxlength="100" />
            <x-input name="idr_per_usd" type="number" step="0.01" min="1" :label="__('IDR per USD')" :value="$method->idr_per_usd" x-bind:required="type !== 'crypto'"
                :hint="__('Rupiah for 1 USD. Example: 16000 means a $10 product costs Rp160,000 before the unique payment code.')" />
        </div>

        <div x-show="type !== 'qris'">
            <x-input name="wallet_address" :label="__('Wallet address / account number / e-wallet number')" :value="$method->wallet_address" input-class="font-mono" autocomplete="off" spellcheck="false" maxlength="255" />
        </div>
        <x-input name="instructions" as="textarea" rows="3" :label="__('Payment instructions')" :value="$method->instructions" optional maxlength="2000" />

        <div class="flex flex-wrap items-start gap-5">
            @if ($method->qrImageUrl())
                <img src="{{ $method->qrImageUrl() }}" alt="{{ __('Current QR image') }}" class="size-28 rounded-xl border border-line bg-white p-1 object-contain">
            @endif
            <div class="min-w-0 flex-1 space-y-2">
                <x-input name="qr_image" type="file" accept="image/jpeg,image/png,image/webp" :label="__('QR image')" :hint="__('Upload the official payment QR. Required for active QRIS; optional for other methods. JPG, PNG or WEBP, max 2 MB.')" class="[&_input]:h-auto [&_input]:py-2.5" />
                @if ($method->qr_image)
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remove_qr" value="1" @checked(old('remove_qr')) class="size-4"> {{ __('Remove uploaded QR') }}</label>
                @endif
            </div>
        </div>

        <x-input name="sort_order" type="number" min="0" max="99999" :label="__('Sort order')" :value="$method->sort_order ?? 0" />
        @include('admin.partials.toggle', ['name' => 'is_active', 'label' => __('Active'), 'checked' => $method->is_active])
        <x-button type="submit" icon="check">{{ __('Save') }}</x-button>
    </form>
@endsection
