<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Services\OrderService;
use App\Support\OrderAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $product = Product::query()->active()->withTranslation()
            ->with(['variants', 'category' => fn ($q) => $q->withTranslation()])
            ->where('slug', $request->string('produk')->value())
            ->first();

        if (! $product) {
            return redirect()->route('products.index')
                ->with('toast', __('Choose a product first.'))->with('toast_type', 'info');
        }

        $variant = $product->variants->firstWhere('id', (int) $request->query('varian')) ?? $product->variants->first();
        $quantity = max(1, min(CheckoutRequest::MAX_QUANTITY, (int) $request->query('qty', 1)));
        $stock = $variant ? $variant->stock : $product->stock;

        if ($stock === 0) {
            return redirect()->route('products.show', $product)
                ->with('toast', __('Sorry, this item is out of stock.'))->with('toast_type', 'error');
        }

        return view('pages.checkout', [
            'product' => $product,
            'variant' => $variant,
            'quantity' => $stock === null ? $quantity : min($quantity, $stock),
            'methods' => PaymentMethod::query()->available()->get(),
        ]);
    }

    public function store(CheckoutRequest $request, OrderService $orders): RedirectResponse
    {
        $order = $orders->create(
            buyer: $request->safe()->only(['customer_name', 'email', 'contact', 'note']),
            product: $request->product(),
            variant: $request->variant(),
            quantity: (int) $request->validated('quantity'),
            method: $request->paymentMethod(),
            locale: app()->getLocale(),
        );

        OrderAccess::grant($order);

        return redirect()->route('payment.show', $order);
    }
}
