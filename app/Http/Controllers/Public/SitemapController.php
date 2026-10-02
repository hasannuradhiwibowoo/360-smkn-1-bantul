<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DistinguishedAlumni;
use App\Models\News;
use App\Support\SchoolContent;

class SitemapController extends Controller
{
    public function index()
    {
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
            route('program-keahlian.index'),
            route('lainnya.ekstrakurikuler'),
            route('lainnya.organisasi'),
            route('lainnya.pkl-terpercaya'),
            route('kontak'),
        ];

        return response()->view('seo.sitemap', [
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
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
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
