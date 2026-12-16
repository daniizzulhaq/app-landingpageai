@extends('layouts.admin')

@section('title', __('Payment methods'))

@section('content')
    @include('admin.partials.header', ['title' => __('Payment methods'), 'subtitle' => __('Manage crypto, bank transfers, e-wallets and QRIS. Only active, complete methods appear at checkout.'), 'action' => ['label' => __('Add payment method'), 'href' => route('admin.payment-methods.create')]])

    <div class="grid gap-5 md:grid-cols-3">
        @foreach ($methods as $method)
            <article class="flex flex-col rounded-2xl border border-line bg-surface p-6">
                <div class="flex items-center justify-between">
                    <x-coin :symbol="$method->isCrypto() ? $method->code : $method->type" class="size-10" />
                    @if (in_array($method->id, $availableIds, true))
                        <x-badge variant="success" dot>{{ __('Active') }}</x-badge>
                    @elseif ($method->is_active)
                        <x-badge variant="warning" dot>{{ __('Incomplete details') }}</x-badge>
                    @else
                        <x-badge>{{ __('Inactive') }}</x-badge>
                    @endif
                </div>
                <h2 class="mt-4 text-lg font-semibold">{{ $method->name }}</h2>
                <p class="text-sm text-muted">{{ $method->isCrypto() ? $method->network : $method->typeLabel() }}</p>
                @if ($method->account_name)<p class="mt-2 text-sm">{{ $method->account_name }}</p>@endif
                <p class="mt-4 font-mono text-xs break-all text-muted">{{ $method->wallet_address ?: '—' }}</p>
                @if ($method->isCrypto())
                    <p class="mt-3 text-sm">1 {{ $method->symbol }} = <strong>{{ \App\Support\Money::usd($method->usd_rate) }}</strong></p>
                @else
                    <p class="mt-3 text-sm">1 USD = <strong>Rp{{ number_format((float) $method->idr_per_usd, 2, ',', '.') }}</strong></p>
                @endif
                <x-button :href="route('admin.payment-methods.edit', $method)" variant="secondary" size="sm" icon="pencil" class="mt-5 self-start">{{ __('Edit') }}</x-button>
            </article>
        @endforeach
    </div>
@endsection
