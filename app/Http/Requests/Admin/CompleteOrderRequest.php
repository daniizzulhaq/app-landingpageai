<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompleteOrderRequest extends FormRequest
{
    protected $errorBag = 'complete';

    public function rules(): array
    {
        return ['delivery_note' => ['required', 'string', 'max:5000']];
    }

    public function attributes(): array
    {
        return ['delivery_note' => __('Delivery')];
    }
}
