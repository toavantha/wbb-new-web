<?php

use App\Http\Middleware\EnforceHttpsAndSecurityHeaders;
use App\Http\Middleware\NormalizeDisplayDates;
use App\Http\Middleware\RedirectLegacyPublicUrls;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Restrict incoming HTTP Host headers to the official WBB domain.
        $middleware->trustHosts(
            at: ['^www\.wbb\.gov\.lk$'],
            subdomains: false
        );
        // The proxy list is TRUSTED_PROXIES, read from config/trustedproxy.php.
        // * trusts every connecting proxy until the hosting addresses are set.
        $middleware->trustProxies(
            headers: Request::HEADER_X_FORWARDED_FOR |
                     Request::HEADER_X_FORWARDED_HOST |
                     Request::HEADER_X_FORWARDED_PORT |
                     Request::HEADER_X_FORWARDED_PROTO
        );

        $middleware->append(EnforceHttpsAndSecurityHeaders::class);
        $middleware->append(RedirectLegacyPublicUrls::class);
        $middleware->appendToGroup('web', SetLocale::class);
        $middleware->appendToGroup('web', NormalizeDisplayDates::class);
        $middleware->redirectGuestsTo(fn (Request $request) => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
