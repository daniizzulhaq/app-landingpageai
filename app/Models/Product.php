<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasTranslations;

    public const BADGES = ['bestseller', 'new'];

    public const COVER_STYLES = ['claude', 'gemini', 'chatgpt', 'workflow', 'bundle'];

    protected $fillable = [
        'category_id', 'slug', 'price_usd', 'stock', 'sold_count', 'badge', 'cover_style',
        'image', 'gallery', 'is_featured', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_usd' => 'decimal:2',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ProductTranslation::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->translate('name'));
    }

    protected function shortDescription(): Attribute
    {
        return Attribute::get(fn () => $this->translate('short_description'));
    }

    public function isOutOfStock(): bool
    {
        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return $this->variants->every(fn (ProductVariant $v) => $v->stock === 0);
        }

        return $this->stock === 0;
    }

    /** Lowest price shown on cards ("from $x" when variants differ). */
    public function startingPrice(): string
    {
        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return (string) $this->variants->min('price_usd');
        }

        return (string) $this->price_usd;
    }

    public function hasPriceRange(): bool
    {
        return $this->relationLoaded('variants') && $this->variants->pluck('price_usd')->unique()->count() > 1;
    }

    public function imageUrl(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    /** @return list<string> */
    public function galleryUrls(): array
    {
        return collect([$this->image, ...($this->gallery ?? [])])
            ->filter()
            ->map(fn ($path) => Storage::disk('public')->url($path))
            ->values()
            ->all();
    }
}
