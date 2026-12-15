<?php

namespace App\Support;

use App\Models\Order;

/**
 * Buyers see an order only after creating it in this browser or proving
 * they own it on the "Track order" page (code + email). Admins see all.
 */
final class OrderAccess
{
    private const KEY = 'orders.access';

    public static function grant(Order $order): void
    {
        session()->put(self::KEY, array_values(array_unique([...session(self::KEY, []), $order->code])));
    }

    public static function allows(Order $order): bool
    {
        return in_array($order->code, session(self::KEY, []), true) || (bool) auth()->user()?->is_admin;
    }
}
