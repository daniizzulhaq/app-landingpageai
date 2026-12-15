<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * For models whose text lives in a *_translations table (one row per locale).
 * The model defines a translations() HasMany relation.
 */
trait HasTranslations
{
    /** Eager load only the rows needed: current locale + content fallback. */
    public function scopeWithTranslation(Builder $query): void
    {
        $query->with(['translations' => fn ($q) => $q->whereIn('locale', array_unique([
            app()->getLocale(),
            config('shop.content_fallback_locale'),
        ]))]);
    }

    public function translation(?string $locale = null): ?Model
    {
        $rows = $this->translations;

        return $rows->firstWhere('locale', $locale ?? app()->getLocale())
            ?? $rows->firstWhere('locale', config('shop.content_fallback_locale'))
            ?? $rows->first();
    }

    public function translate(string $field, ?string $locale = null): ?string
    {
        return $this->translation($locale)?->getAttribute($field);
    }
}
