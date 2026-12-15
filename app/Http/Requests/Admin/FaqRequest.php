<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        $default = Locales::default();

        return [
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'translations' => ['required', 'array'],
            "translations.{$default}.question" => ['required', 'string', 'max:255'],
            "translations.{$default}.answer" => ['required', 'string', 'max:3000'],
            'translations.*.question' => ['nullable', 'string', 'max:255'],
            'translations.*.answer' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function attributes(): array
    {
        $default = Locales::default();
        $label = Locales::all()[$default]['label'];

        return [
            "translations.{$default}.question" => __('Question (:lang)', ['lang' => $label]),
            "translations.{$default}.answer" => __('Answer (:lang)', ['lang' => $label]),
        ];
    }
}
