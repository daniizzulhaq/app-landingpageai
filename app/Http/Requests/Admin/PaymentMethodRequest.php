<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PaymentMethodRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'remove_qr' => $this->boolean('remove_qr'),
            'wallet_address' => trim((string) $this->input('wallet_address')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $addressRule = $this->route('paymentMethod')->code === 'btc'
            ? 'regex:/^(bc1[a-z0-9]{25,62}|[13][a-km-zA-HJ-NP-Z1-9]{25,34})$/'
            : 'regex:/^T[1-9A-HJ-NP-Za-km-z]{33}$/'; // Tron address (USDT TRC20 and TRX)

        return [
            'name' => ['required', 'string', 'max:40'],
            'network' => ['required', 'string', 'max:40'],
            'wallet_address' => ['nullable', 'required_if_accepted:is_active', 'string', $addressRule],
            'usd_rate' => ['required', 'numeric', 'gt:0', 'max:10000000'],
            'qr_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_qr' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('Name'),
            'wallet_address' => __('Wallet address'),
            'usd_rate' => __('USD rate'),
            'qr_image' => __('QR image'),
            'network' => __('Network'),
        ];
    }

    public function messages(): array
    {
        return [
            'wallet_address.regex' => __('This does not look like a valid address for this network.'),
            'wallet_address.required_if_accepted' => __('An active method needs a wallet address.'),
        ];
    }
}
