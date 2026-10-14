<?php

use App\Http\Middleware\CachePublicPage;
use App\Http\Middleware\EnsureUserCanAccessAdmin;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware(['web', 'auth', 'admin'])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserCanAccessAdmin::class,
        ]);

        /* Cache halaman publik dipasang paling depan — sebelum StartSession.
           Dengan begitu, pengunjung anonim yang dilayani dari cache tidak
           menjalankan session sama sekali: tidak ada Set-Cookie, tidak ada
           enkripsi cookie, overhead per request minimal. Middleware sendiri
           mem-bypass request yang membawa cookie session (pengunjung login)
           dan path auth/admin/asisten, sehingga yang ter-cache hanya
           halaman publik untuk pengunjung anonim. */
        $middleware->prepend(CachePublicPage::class);

        $middleware->append(SecurityHeaders::class);

        /* Panel admin hanya bisa dicapai setelah melewati halaman /login/admin.
           Pengunjung yang belum login selalu diarahkan ke sana, bukan ke /admin. */
        $middleware->redirectGuestsTo(fn (): string => route('admin.login'));

        /* Pengguna yang sudah login dan membuka /login/admin diarahkan ke panel admin,
           bukan ke beranda. Ini mencegah "kembali ke beranda" saat ingin masuk admin lagi. */
        $middleware->redirectUsersTo(fn (): string => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
