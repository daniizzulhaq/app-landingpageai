<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use App\Support\Locales;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $default = Locales::default();
        $slug = $this->input('slug') ?: Str::slug((string) $this->input("translations.{$default}.name"));

        $this->merge([
            'slug' => Str::slug($slug),
            'is_active' => $this->boolean('is_active'),
            'is_featured' => $this->boolean('is_featured'),
            'remove_image' => $this->boolean('remove_image'),
            'variants' => collect($this->input('variants', []))
                ->filter(fn ($v) => filled($v['name'][$default] ?? null) || filled($v['price_usd'] ?? null))
                ->values()->all(),
            'translations' => collect($this->input('translations', []))->map(function ($t) {
                $t['faq'] = collect($t['faq'] ?? [])->filter(fn ($f) => filled($f['q'] ?? null) || filled($f['a'] ?? null))->values()->all();

                return $t;
            })->all(),
        ]);
    }

    public function rules(): array
    {
        $default = Locales::default();

        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'slug' => ['required', 'alpha_dash', 'max:120', Rule::unique('products', 'slug')->ignore($this->route('product'))],
            'price_usd' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'badge' => ['nullable', Rule::in(Product::BADGES)],
            'cover_style' => ['required', Rule::in(Product::COVER_STYLES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['boolean'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],

            'translations' => ['required', 'array'],
            "translations.{$default}.name" => ['required', 'string', 'max:160'],
            'translations.*.name' => ['nullable', 'string', 'max:160'],
            'translations.*.short_description' => ['nullable', 'string', 'max:300'],
            'translations.*.description' => ['nullable', 'string', 'max:10000'],
            'translations.*.terms' => ['nullable', 'string', 'max:10000'],
            'translations.*.faq' => ['array', 'max:20'],
            'translations.*.faq.*.q' => ['required', 'string', 'max:255'],
            'translations.*.faq.*.a' => ['required', 'string', 'max:2000'],

            'variants' => ['array', 'max:12'],
            'variants.*.id' => ['nullable', 'integer'],
            "variants.*.name.{$default}" => ['required', 'string', 'max:80'],
            'variants.*.name.*' => ['nullable', 'string', 'max:80'],
            'variants.*.price_usd' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        $default = Locales::default();

        return [
            "translations.{$default}.name" => __('Name (:lang)', ['lang' => Locales::all()[$default]['label']]),
            'translations.*.faq.*.q' => __('Question'),
            'translations.*.faq.*.a' => __('Answer'),
            "variants.*.name.{$default}" => __('Package name'),
            'variants.*.price_usd' => __('Package price'),
            'price_usd' => __('Price (USD)'),
            'slug' => 'Slug',
            'image' => __('Image'),
        ];
    }
}
