<?php

namespace App\Http\Requests;

use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public const MAX_QUANTITY = 10;

    private ?Product $product = null;

    public function rules(): array
    {
        return [
            'product' => ['required', 'string', 'exists:products,slug'],
            'variant' => ['nullable', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.self::MAX_QUANTITY],
            'customer_name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'contact' => ['required', 'string', 'min:4', 'max:60'],
            'note' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => __('Full name'),
            'email' => __('Email'),
            'contact' => __('WhatsApp / Telegram'),
            'note' => __('Note'),
            'payment_method' => __('Payment method'),
            'quantity' => __('Quantity'),
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $product = $this->product();
            if (! $product) {
                $validator->errors()->add('product', __('This product is no longer available.'));

                return;
            }

            if ($product->variants->isNotEmpty() && ! $this->variant()) {
                $validator->errors()->add('variant', __('Choose a package.'));
            }

            $stock = $this->variant()?->stock ?? ($product->variants->isEmpty() ? $product->stock : null);
            if ($stock !== null && $stock < (int) $this->input('quantity')) {
                $validator->errors()->add('quantity', __('Only :count left in stock.', ['count' => $stock]));
            }

            if (! $this->paymentMethod()) {
                $validator->errors()->add('payment_method', __('Choose a payment method.'));
            }
        }];
    }

    public function product(): ?Product
    {
        return $this->product ??= Product::query()->active()->with(['variants', 'translations'])
            ->where('slug', $this->input('product'))->first();
    }

    public function variant(): ?ProductVariant
    {
        return $this->product()?->variants->firstWhere('id', (int) $this->input('variant'));
    }

    public function paymentMethod(): ?PaymentMethod
    {
        return PaymentMethod::query()->available()->where('code', $this->input('payment_method'))->first();
    }
}
