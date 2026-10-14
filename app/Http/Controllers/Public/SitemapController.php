<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DistinguishedAlumni;
use App\Models\News;
use App\Support\SchoolContent;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /**
     * Cache hasil sitemap selama satu jam.
     *
     * Sitemap menyusun hingga 500 berita dan seluruh arsip lulusan terbaik pada
     * tiap permintaan; isinya boleh sedikit tertinggal karena hanya dibaca
     * crawler. Kunci tunggal tanpa parameter, jadi tidak ada risiko kebocoran
     * antar pengguna.
     */
    private const CACHE_KEY = 'seo.sitemap';

    public function index(): Response
    {
        $xml = Cache::remember(self::CACHE_KEY, now()->addHour(), function (): string {
            $static = [
                route('beranda'),
                route('join-us'),
                route('school-map'),
                route('blud'),
                route('profil.sejarah'),
                route('profil.visi-misi'),
                route('profil.struktur-organisasi'),
                route('profil.sarana-prasarana'),
                route('profil.teaching-factory'),
                route('profil.kerja-sama'),
                route('informasi.index'),
                route('informasi.prestasi'),
                route('informasi.lulusan-terbaik'),
                route('informasi.download'),
                route('informasi.spmb'),
                route('informasi.pkl'),
                route('program-keahlian.index'),
                route('lainnya.ekstrakurikuler'),
                route('lainnya.organisasi'),
                route('kontak'),
            ];

            return view('seo.sitemap', [
                'staticUrls' => $static,
                'programs' => collect(SchoolContent::programs())
                    ->map(fn (array $program): string => route('program-keahlian.show', $program['slug']))
                    ->all(),
                'news' => News::query()->terbaru()->take(500)->get()->map(fn ($n) => route('informasi.show', $n))->all(),
                'alumni' => DistinguishedAlumni::query()->published()->ordered()->get()
                    ->map(fn ($a) => route('informasi.lulusan-terbaik.show', $a))->all(),
                'organizations' => [],
                'partners' => collect(SchoolContent::partnerDirectory())
                    ->map(fn (array $partner): string => route('profil.kerja-sama.show', $partner['slug']))
                    ->all(),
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
