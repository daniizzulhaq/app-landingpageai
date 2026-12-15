<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\Locales;
use Illuminate\Database\Eloquent\Model;

trait SyncsTranslations
{
    /**
     * Save one translation row per locale. A locale whose $requiredField is
     * empty is removed (it then falls back to the default language).
     *
     * @param  array<string, array<string, mixed>>  $input  translations[locale][field]
     * @param  list<string>  $fields
     */
    protected function syncTranslations(Model $model, array $input, array $fields, string $requiredField): void
    {
        foreach (Locales::codes() as $locale) {
            $values = collect($input[$locale] ?? [])->only($fields)->all();

            if (blank($values[$requiredField] ?? null)) {
                $model->translations()->where('locale', $locale)->delete();

                continue;
            }

            $model->translations()->updateOrCreate(['locale' => $locale], $values);
        }
    }
}
