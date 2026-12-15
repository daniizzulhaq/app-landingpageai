<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/** The admin panel has no locale in its URLs: it uses the visitor's saved choice. */
class AdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Locales::preferred($request);

        app()->setLocale($locale);
        Carbon::setLocale(Locales::carbon($locale));

        return $next($request);
    }
}
