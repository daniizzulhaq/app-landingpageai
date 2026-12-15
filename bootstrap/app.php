<?php

use App\Http\Middleware\AdminLocale;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Behind a tunnel or reverse proxy (ngrok, Cloudflare, a load balancer)
        // the app must read X-Forwarded-Proto/Host, otherwise it builds http://
        // asset and form URLs on an https page and the browser blocks them.
        // TRUSTED_PROXIES: "*" (default) or a comma-separated list of proxy IPs.
        $proxies = env('TRUSTED_PROXIES', '*');
        $middleware->trustProxies(at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));

        $middleware->alias([
            'locale' => SetLocale::class,
            'admin.locale' => AdminLocale::class,
            'admin' => EnsureAdmin::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));

        // Set the locale before route model binding so bound models
        // (products, categories) can load the right translation.
        $middleware->prependToPriorityList(
            before: \Illuminate\Routing\Middleware\SubstituteBindings::class,
            prepend: SetLocale::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
