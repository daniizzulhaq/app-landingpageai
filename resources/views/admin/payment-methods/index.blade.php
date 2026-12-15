@extends('layouts.admin')

@section('title', __('Payment methods'))

@section('content')
    @include('admin.partials.header', ['title' => __('Payment methods'), 'subtitle' => __('Buyers only see methods that are active and have a wallet address.')])

    <div class="grid gap-5 md:grid-cols-3">
        @foreach ($methods as $method)
            <article class="flex flex-col rounded-2xl border border-line bg-surface p-6">
                <div class="flex items-center justify-between">
                    <x-coin :symbol="$method->code" class="size-10" />
                    @if ($method->is_active && $method->wallet_address)
                        <x-badge variant="success" dot>{{ __('Active') }}</x-badge>
                    @elseif ($method->is_active)
                        <x-badge variant="warning" dot>{{ __('No address') }}</x-badge>
                    @else
                        <x-badge>{{ __('Inactive') }}</x-badge>
                    @endif
                </div>
                <h2 class="mt-4 text-lg font-semibold">{{ $method->name }}</h2>
                <p class="text-sm text-muted">{{ $method->network }}</p>
                <p class="mt-4 font-mono text-xs break-all text-muted">{{ $method->wallet_address ?: '—' }}</p>
                <p class="mt-3 text-sm">1 {{ $method->symbol }} = <strong>{{ \App\Support\Money::usd($method->usd_rate) }}</strong></p>
                <x-button :href="route('admin.payment-methods.edit', $method)" variant="secondary" size="sm" icon="pencil" class="mt-5 self-start">{{ __('Edit') }}</x-button>
            </article>
        @endforeach
    </div>
@endsection
