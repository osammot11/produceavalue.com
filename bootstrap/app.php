<?php

use App\Http\Middleware\SecureHost;
use App\Http\Middleware\TrackPageView;
use App\Support\Consent;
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
        // Cookie scritti dal browser (banner e Pixel): Laravel non deve cifrarli né scartarli.
        $middleware->encryptCookies(except: [Consent::COOKIE, '_fbp', '_fbc']);

        $middleware->prepend(SecureHost::class);
        $middleware->web(append: [TrackPageView::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
