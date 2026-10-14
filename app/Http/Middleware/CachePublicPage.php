<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CachePublicPage
{
    /**
     * TTL cache halaman publik dalam detik.
     */
    private const TTL = 300;

    /**
     * Prefix path yang tidak boleh dilayani dari cache.
     *
     * @var list<string>
     */
    private const EXCLUDED_PREFIXES = [
        'admin',
        'login',
        'asisten',
        'sitemap.xml',
        'robots.txt',
        'up',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->isCacheableRequest($request)) {
            return $next($request);
        }

        $key = $this->cacheKey($request);

        $cached = Cache::get($key);

        if (is_array($cached)) {
            return new Response(
                $cached['content'],
                $cached['status'],
                $cached['headers'] + ['X-Cache' => 'HIT'],
            );
        }

        $response = $next($request);

        if ($this->isCacheableResponse($response)) {
            Cache::put($key, [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'headers' => $this->storableHeaders($response->headers->all()),
            ], self::TTL);

            $response->headers->set('X-Cache', 'MISS');
        }

        return $response;
    }

    private function isCacheableRequest(Request $request): bool
    {
        if (! $request->isMethodCacheable()) {
            return false;
        }

        if ($this->isExcludedPath($request->path())) {
            return false;
        }

        // Keberadaan cookie session berarti pengunjung berpotensi login.
        // Response miliknya tidak boleh dibagikan ke pengunjung lain,
        // jadi request seperti ini dilayani PHP penuh tanpa cache.
        return $request->cookies->get(config('session.cookie')) === null;
    }

    private function isCacheableResponse(Response $response): bool
    {
        if ($response->getStatusCode() !== 200) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type');

        return str_contains($contentType, 'text/html');
    }

    private function isExcludedPath(string $path): bool
    {
        foreach (self::EXCLUDED_PREFIXES as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    private function cacheKey(Request $request): string
    {
        return 'public-page:'.sha1($request->getMethod().'|'.$request->fullUrl());
    }

    /**
     * Simpan hanya header yang aman untuk dibagikan antar pengunjung.
     * Cookie dan header terkait session tidak ikut tersimpan.
     *
     * @param  array<string, list<string>>  $headers
     * @return array<string, list<string>>
     */
    private function storableHeaders(array $headers): array
    {
        $excluded = ['set-cookie', 'php-debugbar', 'laravel-cookie-consent'];

        return collect($headers)
            ->reject(fn (array $values, string $name): bool => in_array(strtolower($name), $excluded, true))
            ->all();
    }
}
