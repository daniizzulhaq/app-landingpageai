{{-- Orders table. $orders: iterable of Order with paymentMethod loaded. --}}
<div class="overflow-hidden rounded-2xl border border-line bg-surface">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b border-line bg-canvas/60 text-xs font-semibold tracking-wide text-muted uppercase">
                <tr>
                    <th scope="col" class="px-5 py-3">{{ __('Code') }}</th>
                    <th scope="col" class="px-5 py-3">{{ __('Buyer') }}</th>
                    <th scope="col" class="px-5 py-3">{{ __('Total') }}</th>
                    <th scope="col" class="px-5 py-3">{{ __('Method') }}</th>
                    <th scope="col" class="px-5 py-3">{{ __('Status') }}</th>
                    <th scope="col" class="px-5 py-3">{{ __('Date') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($orders as $order)
                    <tr class="relative hover:bg-canvas/60">
                        <td class="px-5 py-3.5 font-mono font-semibold">
                            <a href="{{ route('admin.orders.show', $order) }}" class="after:absolute after:inset-0">{{ $order->code }}</a>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="block font-medium">{{ $order->customer_name }}</span>
                            <span class="block text-muted">{{ $order->email }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-semibold">{{ \App\Support\Money::usd($order->total_usd) }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-2"><x-coin :symbol="$order->isCrypto() ? $order->paymentMethod->code : $order->payment_type" class="size-5" /> {{ $order->coin_symbol }}</span>
                        </td>
                        <td class="px-5 py-3.5"><x-badge :variant="$order->status->badge()" dot>{{ $order->status->label() }}</x-badge></td>
                        <td class="px-5 py-3.5 whitespace-nowrap text-muted" title="{{ $order->created_at->format('Y-m-d H:i') }}">{{ $order->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
