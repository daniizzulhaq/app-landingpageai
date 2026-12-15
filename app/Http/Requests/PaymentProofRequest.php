<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentProofRequest extends FormRequest
{
    public function prepareForValidation(): void
    {
        // Explorers often show the hash with a 0x prefix or surrounding spaces.
        $this->merge(['txid' => preg_replace('/^0x/i', '', trim((string) $this->input('txid')))]);
    }

    public function rules(): array
    {
        return [
            'proof' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'txid' => ['required', 'string', 'regex:/^[A-Fa-f0-9]{64}$/'],
            'payment_note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'proof' => __('Transfer proof'),
            'txid' => __('TXID / hash'),
            'payment_note' => __('Note'),
        ];
    }

    public function messages(): array
    {
        return [
            'txid.regex' => __('A TXID is 64 characters (0-9, a-f). Copy it from your wallet or the explorer.'),
            'proof.max' => __('The image is larger than 5 MB.'),
            'proof.mimes' => __('Upload a JPG, PNG or WEBP image.'),
            'proof.image' => __('Upload a JPG, PNG or WEBP image.'),
        ];
    }
}
