<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\Cache;

class StoreStats
{
    /**
     * Real numbers from settled orders. avg_delivery_minutes is the average
     * time from proof upload to delivery, null while there is no data.
     *
     * @return array{orders: int, customers: int, avg_delivery_minutes: ?int}
     */
    public function get(): array
    {
        return Cache::remember('store.stats', now()->addMinutes(10), function () {
            $settled = Order::query()->whereIn('status', OrderStatus::settled());

            $durations = Order::query()
                ->where('status', OrderStatus::Completed)
                ->whereNotNull('proof_submitted_at')
                ->latest('completed_at')
                ->limit(200)
                ->get(['proof_submitted_at', 'completed_at'])
                ->map(fn (Order $o) => $o->proof_submitted_at->diffInMinutes($o->completed_at));

            return [
                'orders' => (clone $settled)->count(),
                'customers' => (clone $settled)->distinct()->count('email'),
                'avg_delivery_minutes' => $durations->isEmpty() ? null : (int) round($durations->avg()),
            ];
        });
    }

    public static function forget(): void
    {
        Cache::forget('store.stats');
    }
}
