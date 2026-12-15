<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\OrderAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function show(Order $order, OrderService $orders): View|RedirectResponse
    {
        if (! OrderAccess::allows($order)) {
            return self::askForEmail($order);
        }

        $orders->expireIfDue($order);
        $order->load('items', 'paymentMethod');

        return view('pages.orders.show', compact('order'));
    }

    public function check(Request $request): View
    {
        return view('pages.orders.check', ['code' => Str::upper($request->string('kode')->limit(20, '')->value())]);
    }

    public function lookup(CheckOrderRequest $request): RedirectResponse
    {
        $order = Order::query()
            ->where('code', Str::upper(trim($request->validated('code'))))
            ->where('email', Str::lower(trim($request->validated('email'))))
            ->first();

        if (! $order) {
            return back()->withInput()->withErrors(['code' => __('No order matches this code and email. Check both and try again.')]);
        }

        OrderAccess::grant($order);

        return redirect()->route('orders.show', $order);
    }

    /** Someone opened an order link in a browser that has not proven ownership yet. */
    public static function askForEmail(Order $order): RedirectResponse
    {
        return redirect()->route('orders.check', ['kode' => $order->code])
            ->with('toast', __('Enter the email used for this order to open it.'))->with('toast_type', 'info');
    }
}
