<?php

namespace App\Http\Requests\Admin;

use App\Models\PaymentMethod;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PaymentMethodRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $method = $this->route('paymentMethod');
        $type = $method?->type ?? $this->input('type', 'crypto');
        $this->merge([
            // Type and code are permanent so existing orders keep their meaning.
            'type' => $type,
            'code' => $method?->code ?? ($this->filled('code')
                ? strtolower(trim((string) $this->input('code')))
                : $type.'-'.Str::lower(Str::random(10))),
            'symbol' => $type === 'crypto' ? $this->input('symbol', $method?->symbol) : 'IDR',
            'decimals' => $type === 'crypto' ? $this->input('decimals', $method?->decimals) : 0,
            'network' => $type === 'crypto' ? $this->input('network') : $type,
            'usd_rate' => $type === 'crypto' ? $this->input('usd_rate') : '1',
            'explorer_url' => $type === 'crypto' ? $this->input('explorer_url', $method?->explorer_url) : '',
            'account_name' => $type === 'crypto' ? null : (trim((string) $this->input('account_name')) ?: null),
            'idr_per_usd' => $type === 'crypto' ? null : $this->input('idr_per_usd'),
            'is_active' => $this->boolean('is_active'),
            'remove_qr' => $this->boolean('remove_qr'),
            'wallet_address' => trim((string) $this->input('wallet_address')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $crypto = $this->input('type') === 'crypto';
        $addressRules = ['nullable', 'string', 'max:255'];
        if ($this->boolean('is_active') && $this->input('type') !== 'qris') {
            $addressRules[] = 'required';
        }
        if ($crypto && $this->input('code') === 'btc') {
            $addressRules[] = 'regex:/^(bc1[a-z0-9]{25,62}|[13][a-km-zA-HJ-NP-Z1-9]{25,34})$/';
        } elseif ($crypto && in_array($this->input('code'), ['usdt', 'trx'], true)) {
            $addressRules[] = 'regex:/^T[1-9A-HJ-NP-Za-km-z]{33}$/';
        }

        return [
            'name' => ['required', 'string', 'max:40'],
            'type' => ['required', Rule::in(PaymentMethod::TYPES)],
            'code' => ['required', 'string', 'max:40', 'regex:/^[a-z0-9_-]+$/', Rule::unique('payment_methods')->ignore($this->route('paymentMethod'))],
            'symbol' => ['required', 'string', 'max:12'],
            'decimals' => ['required', 'integer', 'min:0', 'max:8'],
            'explorer_url' => ['nullable', 'string', 'max:255', function (string $attribute, mixed $value, Closure $fail) {
                if (! is_string($value) || ! Str::isUrl(str_replace('{txid}', str_repeat('a', 64), $value), ['http', 'https'])) {
                    $fail(__('validation.url', ['attribute' => __('Explorer URL')]));
                }
            }],
            'network' => ['required', 'string', 'max:40'],
            'wallet_address' => $addressRules,
            'account_name' => [Rule::requiredIf(! $crypto && $this->boolean('is_active')), 'nullable', 'string', 'max:100'],
            'idr_per_usd' => [Rule::requiredIf(! $crypto), 'nullable', 'numeric', 'min:1', 'max:1000000000', 'decimal:0,2'],
            'instructions' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'usd_rate' => ['required', 'numeric', 'gt:0', 'max:10000000'],
            'qr_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_qr' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $existingQr = $this->route('paymentMethod')?->qr_image;
            if ($this->input('type') === 'qris' && $this->boolean('is_active')
                && ! $this->hasFile('qr_image') && (! $existingQr || $this->boolean('remove_qr'))) {
                $validator->errors()->add('qr_image', __('An active QRIS method needs an uploaded QR image.'));
            }
        }];
    }

    public function attributes(): array
    {
        return [
            'name' => __('Name'),
            'wallet_address' => $this->input('type') === 'crypto' ? __('Wallet address') : __('Account / e-wallet number'),
            'usd_rate' => __('USD rate'),
            'qr_image' => __('QR image'),
            'network' => __('Network'),
            'account_name' => __('Account holder / merchant name'),
            'idr_per_usd' => __('IDR per USD'),
        ];
    }

    public function messages(): array
    {
        return [
            'wallet_address.regex' => __('This does not look like a valid address for this network.'),
            'wallet_address.required' => __('An active method needs a receiving address or account number.'),
        ];
    }
}
