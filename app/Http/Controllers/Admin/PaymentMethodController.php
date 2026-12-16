<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentMethodRequest;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        return view('admin.payment-methods.index', [
            'methods' => PaymentMethod::query()->orderBy('sort_order')->orderBy('id')->get(),
            'availableIds' => PaymentMethod::query()->available()->pluck('id')->all(),
        ]);
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.form', ['method' => $paymentMethod]);
    }

    public function create(): View
    {
        return view('admin.payment-methods.form', ['method' => new PaymentMethod([
            'type' => 'bank', 'symbol' => 'IDR', 'decimals' => 0, 'is_active' => false, 'sort_order' => 0,
        ])]);
    }

    public function store(PaymentMethodRequest $request): RedirectResponse
    {
        $this->saveMethod($request, new PaymentMethod);

        return redirect()->route('admin.payment-methods.index')->with('toast', __('Payment method saved.'));
    }

    public function update(PaymentMethodRequest $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $this->saveMethod($request, $paymentMethod);

        return redirect()->route('admin.payment-methods.index')->with('toast', __('Payment method saved.'));
    }

    private function saveMethod(PaymentMethodRequest $request, PaymentMethod $paymentMethod): void
    {
        $data = $request->safe()->except(['qr_image', 'remove_qr']);
        $data['sort_order'] = $data['sort_order'] ?? $paymentMethod->sort_order ?? 0;
        $data['explorer_url'] = $data['explorer_url'] ?? '';
        $oldQr = $paymentMethod->qr_image;

        if ($request->boolean('remove_qr') || $request->hasFile('qr_image')) {
            $data['qr_image'] = null;
        }
        if ($request->hasFile('qr_image')) {
            $data['qr_image'] = $request->file('qr_image')->store('qr', 'public');
        }

        $paymentMethod->fill($data)->save();
        // QR images used by existing orders must remain available to those buyers.
        if ($oldQr && $oldQr !== $paymentMethod->qr_image && ! Order::query()->where('payment_qr_image', $oldQr)->exists()) {
            Storage::disk('public')->delete($oldQr);
        }
    }
}
