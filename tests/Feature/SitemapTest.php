<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_tampil_sebagai_xml_dan_memuat_url_utama(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertHeader('Cache-Control', 'max-age=3600, public')
            ->assertSee(route('beranda'), false)
            ->assertSee(route('informasi.pkl'), false)
            ->assertSee(route('informasi.prestasi'), false)
            ->assertDontSee('/profil/', false)
            ->assertDontSee('/program-keahlian', false)
            ->assertDontSee('/lainnya/', false);
    }

    public function test_robots_mengarahkan_crawler_ke_sitemap(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'), false)
            ->assertSee('Disallow: /admin', false);
    }
}
