<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\PaymentProofRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\OrderAccess;
use App\Support\Qr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Order $order, OrderService $orders): View|RedirectResponse
    {
        if (! OrderAccess::allows($order)) {
            return OrderController::askForEmail($order);
        }

        $orders->expireIfDue($order);

        if (! $order->status->acceptsProof() && $order->status !== OrderStatus::Expired) {
            return redirect()->route('orders.show', $order);
        }

        $order->load('items', 'paymentMethod');

        return view('pages.payment', [
            'order' => $order,
            'qr' => $order->payment_qr_image
                ? Storage::disk('public')->url($order->payment_qr_image)
                : ($order->isCrypto() ? Qr::dataUri($order->wallet_address) : null),
        ]);
    }

    public function store(PaymentProofRequest $request, Order $order, OrderService $orders): RedirectResponse
    {
        abort_unless(OrderAccess::allows($order), 403);

        $orders->expireIfDue($order);

        if (! $order->status->acceptsProof()) {
            return redirect()->route('payment.show', $order)
                ->with('toast', __('This order can no longer receive a payment proof.'))->with('toast_type', 'error');
        }

        $orders->submitProof($order, $request->file('proof'), $request->validated('txid'), $request->validated('payment_note'));

        return redirect()->route('orders.show', $order)
            ->with('toast', __('Payment proof sent. We will verify it shortly.'));
    }
}
