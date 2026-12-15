<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(OrderService $orders): View
    {
        $orders->expireDue();

        return view('admin.dashboard', [
            'cards' => [
                'new_today' => Order::query()->where('created_at', '>=', today())->count(),
                'awaiting_verification' => Order::query()->where('status', OrderStatus::AwaitingVerification)->count(),
                'paid_today' => Order::query()->whereIn('status', OrderStatus::settled())->where('paid_at', '>=', today())->count(),
                'usd_this_month' => (string) Order::query()->whereIn('status', OrderStatus::settled())->where('paid_at', '>=', now()->startOfMonth())->sum('total_usd'),
            ],
            'latest' => Order::query()->with('paymentMethod')->latest()->limit(10)->get(),
        ]);
    }
}
