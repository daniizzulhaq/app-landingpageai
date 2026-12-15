<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'price_usd', 'stock', 'sort_order'];

    protected function casts(): array
    {
        return ['name' => 'array', 'price_usd' => 'decimal:2'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function label(?string $locale = null): string
    {
        $names = $this->name ?? [];

        return $names[$locale ?? app()->getLocale()]
            ?? $names[config('shop.content_fallback_locale')]
            ?? (string) reset($names);
    }
}
