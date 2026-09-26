<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProbeTest extends TestCase
{
    use RefreshDatabase;

    public static function paths(): array
    {
        return [
            ['beranda', '/'],
            ['join-us', '/join-us'],
            ['school-map', '/school-map'],
            ['profil.sejarah', '/profil/sejarah'],
            ['profil.visi-misi', '/profil/visi-misi'],
            ['profil.struktur-organisasi', '/profil/struktur-organisasi'],
            ['profil.sarana-prasarana', '/profil/sarana-prasarana'],
            ['profil.teaching-factory', '/profil/teaching-factory'],
            ['informasi.index', '/informasi'],
            ['informasi.prestasi', '/informasi/prestasi'],
            ['informasi.download', '/informasi/download'],
            ['informasi.spmb', '/informasi/spmb'],
            ['lainnya.ekstrakurikuler', '/lainnya/ekstrakurikuler'],
            ['lainnya.organisasi', '/lainnya/organisasi'],
            ['kontak', '/kontak'],
            ['sitemap', '/sitemap.xml'],
            ['robots', '/robots.txt'],
        ];
    }

    #[DataProvider('paths')]
    public function test_public_pages_render(string $name, string $uri): void
    {
        $this->seed();
        $this->get($uri)->assertOk();
    }
}
