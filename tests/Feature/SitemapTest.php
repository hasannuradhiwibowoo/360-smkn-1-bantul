<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitemapTest extends TestCase
{
    public function test_sitemap_tampil_sebagai_xml_dan_memuat_url_utama(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertHeader('Cache-Control', 'max-age=3600, public')
            ->assertSee(route('beranda'), false)
            ->assertSee(route('school-map'), false)
            ->assertDontSee('/informasi', false)
            ->assertDontSee('/join-us', false)
            ->assertDontSee('/blud', false)
            ->assertDontSee('/kontak', false);
    }

    public function test_robots_mengarahkan_crawler_ke_sitemap(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_halaman_publik_memuat_metadata_seo_dan_structured_data(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('name="robots" content="index, follow', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('EducationalOrganization', false);
    }

    public function test_halaman_tidak_ditemukan_noindex(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('noindex, nofollow', false);
    }
}
