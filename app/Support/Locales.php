<?php

namespace App\Support;

use Illuminate\Http\Request;

final class Locales
{
    /** @return array<string, array{label: string, name: string, html: string, carbon: string}> */
    public static function all(): array
    {
        return config('shop.locales');
    }

    /** @return list<string> */
    public static function codes(): array
    {
        return array_keys(self::all());
    }

    public static function default(): string
    {
        return self::codes()[0];
    }

    public static function isSupported(?string $locale): bool
    {
        return $locale !== null && array_key_exists($locale, self::all());
    }

    public static function html(?string $locale = null): string
    {
        return self::all()[$locale ?? app()->getLocale()]['html'];
    }

    public static function carbon(string $locale): string
    {
        return self::all()[$locale]['carbon'];
    }

    /**
     * Pick the locale for a visitor who hit a URL without a locale prefix:
     * saved choice (cookie, then session) first, then the browser language.
     */
    public static function preferred(Request $request): string
    {
        foreach ([$request->cookie('locale'), $request->hasSession() ? $request->session()->get('locale') : null] as $saved) {
            if (self::isSupported($saved)) {
                return $saved;
            }
        }

        // getPreferredLanguage() falls back to the first entry, which is our default.
        return $request->getPreferredLanguage(self::codes()) ?? self::default();
    }

    /**
     * The URL of the current page in another locale. Falls back to that
     * locale's home page when the current route is not localized.
     */
    public static function switchUrl(string $locale): string
    {
        $request = request();
        $route = $request->route();

        if (! $route || ! $route->getName() || ! in_array('locale', $route->parameterNames(), true)) {
            return route('home', ['locale' => $locale]);
        }

        return route(
            $route->getName(),
            array_merge(
                $request->query(),
                // Only real URL parameters: Route::view() adds "view"/"status" defaults.
                array_intersect_key($route->parameters(), array_flip($route->parameterNames())),
                ['locale' => $locale],
            ),
        );
    }
}
