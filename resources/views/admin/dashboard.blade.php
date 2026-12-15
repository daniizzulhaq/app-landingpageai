@extends('layouts.admin')

@section('title', __('Dashboard'))

@section('content')
    @include('admin.partials.header', ['title' => __('Dashboard'), 'subtitle' => now()->translatedFormat('l, j F Y')])

    <dl class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['new_today', 'shopping-bag', __('New orders today'), 'text-ink', null],
            ['awaiting_verification', 'clock-3', __('Awaiting verification'), 'text-warning-ink', route('admin.orders.index', ['status' => 'awaiting_verification'])],
            ['paid_today', 'circle-check', __('Paid today'), 'text-success-ink', null],
            ['usd_this_month', 'trending-up', __('USD this month'), 'text-ink', null],
        ] as [$key, $icon, $label, $tone, $link])
            <div class="relative rounded-2xl border border-line bg-surface p-5">
                <dt class="flex items-center gap-2 text-sm font-medium text-muted"><x-icon :name="$icon" class="size-4" /> {{ $label }}</dt>
                <dd class="mt-3 font-display text-4xl font-semibold tracking-tight {{ $tone }}">
                    {{ $key === 'usd_this_month' ? \App\Support\Money::usd($cards[$key]) : number_format($cards[$key]) }}
                </dd>
                @if ($link && $cards[$key] > 0)
                    <a href="{{ $link }}" class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-accent after:absolute after:inset-0 hover:text-accent-hover">{{ __('Review now') }} <x-icon name="arrow-right" class="size-3.5" /></a>
                @endif
            </div>
        @endforeach
    </dl>

    <section class="mt-10" aria-labelledby="latest-title">
        <div class="mb-4 flex items-center justify-between">
            <h2 id="latest-title" class="text-lg font-semibold tracking-tight">{{ __('Latest orders') }}</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-accent hover:text-accent-hover">{{ __('All orders') }}</a>
        </div>
        @if ($latest->isEmpty())
            @include('partials.empty-state', ['icon' => 'receipt', 'title' => __('No orders yet'), 'text' => __('New orders will appear here.')])
        @else
            @include('admin.partials.orders-table', ['orders' => $latest])
        @endif
    </section>
@endsection
