<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan dasar untuk seluruh respons.
 *
 * Halaman admin dan halaman login mendapat tambahan `no-store` agar HTML yang
 * memuat form kredensial atau data panel tidak tersimpan di cache browser,
 * proxy, maupun shared cache di tengah jalan.
 */
class SecurityHeaders
{
    /**
     * Prefix path yang isinya tidak boleh di-cache dan tidak boleh diindeks.
     *
     * @var list<string>
     */
    private const PRIVATE_PATHS = ['admin', 'admin/*', 'login/admin'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->remove('X-Powered-By');

        if ($request->is(self::PRIVATE_PATHS)) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
        }

        return $response;
    }
}
