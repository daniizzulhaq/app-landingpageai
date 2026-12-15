<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        return view('admin.payment-methods.index', ['methods' => PaymentMethod::query()->orderBy('sort_order')->get()]);
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.form', ['method' => $paymentMethod]);
    }

    public function update(PaymentMethodRequest $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'network', 'wallet_address', 'usd_rate', 'is_active']);

        if (($request->boolean('remove_qr') || $request->hasFile('qr_image')) && $paymentMethod->qr_image) {
            Storage::disk('public')->delete($paymentMethod->qr_image);
            $data['qr_image'] = null;
        }
        if ($request->hasFile('qr_image')) {
            $data['qr_image'] = $request->file('qr_image')->store('qr', 'public');
        }

        $paymentMethod->update($data);

        return redirect()->route('admin.payment-methods.index')->with('toast', __('Payment method saved.'));
    }
}
