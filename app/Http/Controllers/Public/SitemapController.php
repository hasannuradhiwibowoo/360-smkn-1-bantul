<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /**
     * Cache hasil sitemap selama satu jam.
     *
     * Situs publik hanya punya dua halaman, jadi isinya praktis statis.
     * Kunci tunggal tanpa parameter, jadi tidak ada risiko kebocoran antar
     * pengguna.
     */
    private const CACHE_KEY = 'seo.sitemap';

    public function index(): Response
    {
        $xml = Cache::remember(self::CACHE_KEY, now()->addHour(), function (): string {
            $static = [
                route('beranda'),
                route('school-map'),
            ];

            return view('seo.sitemap', [
                'staticUrls' => $static,
                'programs' => [],
                'news' => [],
                'alumni' => [],
                'organizations' => [],
                'partners' => [],
            ])->render();
        });

        // Konten sitemap di-cache sejam, jadi browser/proxy/CDN ikut boleh
        // menyimpannya. `withQueryString()` tidak dipakai di sini sehingga
        // responsnya selalu sama untuk semua pengunjung (aman di-cache publik).
        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Allow: /',
            '',
            'Sitemap: '.route('sitemap'),
            '',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
