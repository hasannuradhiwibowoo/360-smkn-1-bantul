<?php

use App\Http\Middleware\CachePublicPage;
use App\Http\Middleware\SecurityHeaders;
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
        /* Cache halaman publik dipasang paling depan — sebelum StartSession.
           Dengan begitu, pengunjung anonim yang dilayani dari cache tidak
           menjalankan session sama sekali: tidak ada Set-Cookie, tidak ada
           enkripsi cookie, overhead per request minimal. Middleware sendiri
           mem-bypass request yang membawa cookie session dan path non-publik,
           sehingga yang ter-cache hanya halaman publik untuk pengunjung anonim. */
        $middleware->prepend(CachePublicPage::class);

        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
