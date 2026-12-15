<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:120'],
        ];
    }

    public function attributes(): array
    {
        return ['code' => __('Order code'), 'email' => __('Email')];
    }
}
