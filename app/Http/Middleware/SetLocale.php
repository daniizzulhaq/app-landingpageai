<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        abort_unless(Locales::isSupported($locale), 404);

        app()->setLocale($locale);
        Carbon::setLocale(Locales::carbon($locale));

        // route('products.index') etc. fill in the current locale by themselves.
        URL::defaults(['locale' => $locale]);

        // Controllers receive only their own parameters ($slug, $code, ...).
        $request->route()->forgetParameter('locale');

        if ($request->hasSession()) {
            $request->session()->put('locale', $locale);
        }

        if ($request->cookie('locale') !== $locale) {
            Cookie::queue('locale', $locale, config('shop.locale_cookie_minutes'));
        }

        return $next($request);
    }
}
