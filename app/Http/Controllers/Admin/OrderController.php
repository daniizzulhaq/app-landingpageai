<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompleteOrderRequest;
use App\Http\Requests\Admin\RejectOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\StoreStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request, OrderService $orders): View
    {
        $orders->expireDue();

        $status = OrderStatus::tryFrom((string) $request->query('status'));
        $search = trim((string) $request->query('q'));

        return view('admin.orders.index', [
            'status' => $status,
            'search' => $search,
            'counts' => Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'orders' => Order::query()
                ->with('paymentMethod')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('code', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function show(Order $order, OrderService $orders): View
    {
        $orders->expireIfDue($order);
        $order->load('items', 'paymentMethod');

        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order, OrderService $orders): RedirectResponse
    {
        if ($order->status !== OrderStatus::AwaitingVerification) {
            return back()->with('toast', __('This order is not waiting for verification.'))->with('toast_type', 'error');
        }

        $orders->approve($order);
        StoreStats::forget();

        return back()->with('toast', __('Payment approved. Order :code is paid.', ['code' => $order->code]));
    }

    public function reject(RejectOrderRequest $request, Order $order, OrderService $orders): RedirectResponse
    {
        if ($order->status !== OrderStatus::AwaitingVerification) {
            return back()->with('toast', __('This order is not waiting for verification.'))->with('toast_type', 'error');
        }

        $orders->reject($order, $request->validated('reason'));

        return back()->with('toast', __('Payment rejected. The buyer can upload a new proof.'));
    }

    public function complete(CompleteOrderRequest $request, Order $order, OrderService $orders): RedirectResponse
    {
        if ($order->status !== OrderStatus::Paid) {
            return back()->with('toast', __('Only paid orders can be completed.'))->with('toast_type', 'error');
        }

        $orders->complete($order, $request->validated('delivery_note'));
        StoreStats::forget();

        return back()->with('toast', __('Order marked as completed.'));
    }
}
