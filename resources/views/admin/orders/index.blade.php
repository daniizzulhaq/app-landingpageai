@extends('layouts.admin')

@section('title', __('Orders'))

@section('content')
    @include('admin.partials.header', ['title' => __('Orders')])

    <form method="GET" class="flex flex-col gap-3 sm:flex-row" role="search">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status->value }}">
        @endif
        <label class="relative flex-1">
            <span class="sr-only">{{ __('Search by code or email') }}</span>
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('Search by code or email') }}"
                class="h-11 w-full rounded-xl border border-line bg-surface pr-4 pl-12 text-[15px] focus:border-accent focus:ring-2 focus:ring-accent/20 focus:outline-none">
        </label>
        <x-button type="submit" variant="dark">{{ __('Search') }}</x-button>
    </form>

    <nav aria-label="{{ __('Filter by status') }}" class="no-scrollbar mt-5 flex gap-2 overflow-x-auto pb-1">
        @php($chip = 'inline-flex h-9 shrink-0 items-center gap-2 rounded-full border px-3.5 text-sm font-semibold')
        <a href="{{ route('admin.orders.index', array_filter(['q' => $search ?: null])) }}" @class([$chip, 'border-ink bg-ink text-canvas' => ! $status, 'border-line bg-surface text-muted hover:text-ink' => $status])>
            {{ __('All') }} <span class="opacity-70">{{ $counts->sum() }}</span>
        </a>
        @foreach (\App\Enums\OrderStatus::cases() as $case)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $case->value, 'q' => $search ?: null])) }}"
                @class([$chip, 'border-ink bg-ink text-canvas' => $status === $case, 'border-line bg-surface text-muted hover:text-ink' => $status !== $case])
                @if ($status === $case) aria-current="page" @endif>
                {{ $case->label() }} <span class="opacity-70">{{ $counts[$case->value] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-6">
        @if ($orders->isEmpty())
            @include('partials.empty-state', ['icon' => 'search-x', 'title' => __('No orders found'), 'text' => __('Try another status or search.')])
        @else
            @include('admin.partials.orders-table')
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
