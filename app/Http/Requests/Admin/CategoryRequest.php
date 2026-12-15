<?php

namespace App\Http\Requests\Admin;

use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $default = Locales::default();
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: (string) $this->input("translations.{$default}.name")),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $default = Locales::default();

        return [
            'slug' => ['required', 'alpha_dash', 'max:80', Rule::unique('categories', 'slug')->ignore($this->route('category'))],
            'icon' => ['nullable', 'string', 'max:40', 'regex:/^[a-z0-9-]+$/'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'translations' => ['required', 'array'],
            "translations.{$default}.name" => ['required', 'string', 'max:80'],
            'translations.*.name' => ['nullable', 'string', 'max:80'],
            'translations.*.description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        $default = Locales::default();

        return [
            "translations.{$default}.name" => __('Name (:lang)', ['lang' => Locales::all()[$default]['label']]),
            'icon' => __('Icon'),
        ];
    }
}
