<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CachePublicPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_halaman_publik_di_cache_pada_request_kedua(): void
    {
        $first = $this->get('/');
        $first->assertOk();
        $first->assertHeader('X-Cache', 'MISS');

        $second = $this->get('/');
        $second->assertOk();
        $second->assertHeader('X-Cache', 'HIT');
        $this->assertSame($first->getContent(), $second->getContent());
    }

    public function test_cache_hit_tidak_mengirim_cookie_session(): void
    {
        $this->get('/')->assertHeader('X-Cache', 'MISS');

        $hit = $this->get('/');

        $hit->assertHeader('X-Cache', 'HIT');
        // Middleware cache dipasang sebelum StartSession, jadi response HIT
        // dikembalikan tanpa cookie session/XSRF — overhead minimal.
        $hit->assertCookieMissing(config('session.cookie'));
    }

    public function test_query_string_berbeda_mendapat_cache_terpisah(): void
    {
        $this->get('/?page=1')->assertHeader('X-Cache', 'MISS');

        // URL sama → HIT dari cache sebelumnya.
        $this->get('/?page=1')->assertHeader('X-Cache', 'HIT');

        // URL berbeda → belum ada entrinya.
        $this->get('/?page=2')->assertHeader('X-Cache', 'MISS');
    }

    public function test_halaman_dengan_cookie_session_tidak_dilayani_dari_cache(): void
    {
        $this->get('/')->assertHeader('X-Cache', 'MISS');

        $sessionCookie = config('session.cookie');

        $withSession = $this->withCookie($sessionCookie, 'some-session-id')->get('/');

        $withSession->assertOk();
        $withSession->assertHeaderMissing('X-Cache');
    }

    public function test_path_terkecuali_tidak_di_cache(): void
    {
        // GET pada route non-cache tidak boleh menyimpan maupun membaca cache.
        $this->get('/sitemap.xml')->assertHeaderMissing('X-Cache');
        $this->get('/robots.txt')->assertHeaderMissing('X-Cache');
    }

    public function test_response_non_200_tidak_di_cache(): void
    {
        $this->get('/informasi/berita-tidak-ada')->assertNotFound();

        // Tidak ada entry untuk URL itu: request ulang tetap 404 dari PHP,
        // bukan dari cache (X-Cache tidak pernah dipasang).
        $this->get('/informasi/berita-tidak-ada')->assertNotFound()->assertHeaderMissing('X-Cache');
    }

    public function test_menyimpan_berita_mengosongkan_cache_halaman_publik(): void
    {
        $this->get(route('informasi.index'))->assertHeader('X-Cache', 'MISS');
        $this->get(route('informasi.index'))->assertHeader('X-Cache', 'HIT');

        News::create([
            'title' => 'Berita Baru',
            'description' => 'Deskripsi berita baru.',
            'location' => 'Bantul',
            'event_date' => '2026-10-10',
            'involved' => 'Tim Jurnalistik',
            'content' => '<p>Isi berita baru.</p>',
        ]);

        $after = $this->get(route('informasi.index'));
        $after->assertOk();
        $after->assertHeader('X-Cache', 'MISS');
        $after->assertSee('Berita Baru');
    }
}
