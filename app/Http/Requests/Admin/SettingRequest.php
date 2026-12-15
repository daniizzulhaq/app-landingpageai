<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'contact_telegram' => ['nullable', 'string', 'max:40', 'regex:/^@?[A-Za-z0-9_]{4,32}$/'],
            'contact_whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9 ]{8,20}$/'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'hours_open' => ['required', 'date_format:H:i'],
            'hours_close' => ['required', 'date_format:H:i'],
            'hours_timezone' => ['required', 'string', 'max:20'],
        ];
    }

    public function attributes(): array
    {
        return [
            'contact_telegram' => __('Telegram username'),
            'contact_whatsapp' => __('WhatsApp number'),
            'contact_email' => __('Email'),
            'hours_open' => __('Opens at'),
            'hours_close' => __('Closes at'),
            'hours_timezone' => __('Time zone'),
        ];
    }
}
