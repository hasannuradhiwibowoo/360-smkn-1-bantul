<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsAchievementPublicTest extends TestCase
{
    use RefreshDatabase;

    private function news(array $overrides = []): News
    {
        return News::create(array_merge([
            'title' => 'Berita Utama',
            'description' => 'Ringkasan berita utama.',
            'location' => 'Bantul',
            'event_date' => '2026-09-29',
            'involved' => 'Tim Jurnalistik',
            'content' => '<p>Isi lengkap berita.</p>',
        ], $overrides));
    }

    private function achievement(array $overrides = []): Achievement
    {
        return Achievement::create(array_merge([
            'student_name' => 'Reska',
            'competition_name' => 'Lomba Renang',
            'level' => 'Nasional',
            'location' => 'Yogyakarta',
            'date' => '2026-09-29',
            'description' => 'telah menjuarai perlombaan renang nasional.',
        ], $overrides));
    }

    public function test_berita_baru_langsung_tampil_di_beranda_tanpa_status_publikasi(): void
    {
        $this->news();

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Utama')
            ->assertSee('Ringkasan berita utama.')
            ->assertSee('Bantul')
            ->assertSee('29 September 2026')
            ->assertSee('Tim Jurnalistik');
    }

    public function test_berita_terbaru_menjadi_berita_utama_dan_lama_menjadi_pendukung(): void
    {
        $this->news(['title' => 'Berita Lama', 'event_date' => '2026-09-01']);
        $this->news(['title' => 'Berita Terbaru', 'event_date' => '2026-09-30']);

        $response = $this->get('/')->assertOk();

        $content = $response->getContent();
        $featurePos = strpos($content, 'Berita Terbaru');
        $sidePos = strpos($content, 'Berita Lama');

        $this->assertNotFalse($featurePos);
        $this->assertNotFalse($sidePos);
        $this->assertLessThan($sidePos, $featurePos);
    }

    public function test_daftar_berita_menampilkan_konten_dan_urutan_terbaru(): void
    {
        $this->news(['title' => 'Berita Lama', 'event_date' => '2026-09-01']);
        $this->news(['title' => 'Berita Terbaru', 'event_date' => '2026-09-30']);

        $response = $this->get(route('informasi.index'))->assertOk();

        $response->assertSee('Berita Terbaru')
            ->assertSee('Berita Lama')
            ->assertSee('30 September 2026')
            ->assertSee('01 September 2026');

        $content = $response->getContent();

        $this->assertLessThan(
            strpos($content, 'Berita Lama'),
            strpos($content, 'Berita Terbaru'),
        );
    }

    public function test_halaman_detail_berita_menampilkan_isi_lengkap_tanpa_penulis_dan_jam(): void
    {
        $news = $this->news();

        $this->get(route('informasi.show', $news))
            ->assertOk()
            ->assertSee('Isi lengkap berita.')
            ->assertSee('Tim Jurnalistik')
            ->assertSee('29 September 2026')
            ->assertDontSee('kali dibaca')
            ->assertDontSee('Penulis');
    }

    public function test_beranda_menampilkan_badge_berita_terbaru_pada_berita_utama(): void
    {
        $this->news(['title' => 'Berita Utama Hari Ini']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Terbaru')
            ->assertSee('Berita Utama Hari Ini');
    }

    public function test_detail_berita_hanya_menampilkan_berita_terpilih_tanpa_sidebar_dan_bagikan(): void
    {
        $selected = $this->news(['title' => 'Berita Terpilih']);
        $this->news(['title' => 'Berita Lain Yang Tidak Diminta']);

        $this->get(route('informasi.show', $selected))
            ->assertOk()
            ->assertSee('Berita Terpilih')
            ->assertDontSee('Berita Lain Yang Tidak Diminta')
            ->assertDontSee('Berita Lainnya')
            ->assertDontSee('Semua Berita')
            ->assertDontSee('Bagikan');
    }

    public function test_detail_berita_menampilkan_ringkasan_dan_yang_terlibat(): void
    {
        $news = $this->news([
            'description' => 'Ringkasan kenapa berita ini penting.',
            'involved' => 'Kelas XI RPL',
        ]);

        $this->get(route('informasi.show', $news))
            ->assertOk()
            ->assertSee('Ringkasan kenapa berita ini penting.')
            ->assertSee('Yang Terlibat')
            ->assertSee('Kelas XI RPL');
    }

    public function test_berita_tanpa_status_tetap_dapat_dibuka(): void
    {
        $news = $this->news();

        $this->get(route('informasi.show', $news))->assertOk();
    }

    public function test_prestasi_baru_langsung_tampil_di_beranda_dan_urut_terbaru(): void
    {
        $this->achievement(['competition_name' => 'Lomba Lama', 'date' => '2026-09-01']);
        $this->achievement(['competition_name' => 'Lomba Terbaru', 'date' => '2026-09-30']);
        $this->achievement(['competition_name' => 'Lomba Ketiga', 'date' => '2026-09-20']);
        $this->achievement(['competition_name' => 'Lomba Keempat', 'date' => '2026-09-10']);

        $response = $this->get('/')->assertOk();

        $response->assertSee('Lomba Terbaru')
            ->assertSee('Lomba Ketiga')
            ->assertSee('Lomba Keempat')
            ->assertDontSee('Lomba Lama');

        $content = $response->getContent();

        $this->assertLessThan(strpos($content, 'Lomba Ketiga'), strpos($content, 'Lomba Terbaru'));
        $this->assertLessThan(strpos($content, 'Lomba Keempat'), strpos($content, 'Lomba Ketiga'));
    }

    public function test_kartu_prestasi_menampilkan_tingkat_peserta_penjelasan_lokasi_dan_tanggal(): void
    {
        $this->achievement();

        $this->get('/')
            ->assertOk()
            ->assertSee('Nasional')
            ->assertSee('Reska')
            ->assertSee('telah menjuarai perlombaan renang nasional.')
            ->assertSee('Yogyakarta')
            ->assertSee('29 September 2026');
    }

    public function test_daftar_prestasi_menampilkan_konten_dan_urutan_terbaru(): void
    {
        $this->achievement(['competition_name' => 'Lomba Lama', 'date' => '2026-09-01']);
        $this->achievement(['competition_name' => 'Lomba Terbaru', 'date' => '2026-09-30']);

        $response = $this->get(route('informasi.prestasi'))->assertOk();

        $response->assertSee('Lomba Terbaru')->assertSee('Lomba Lama');

        $content = $response->getContent();

        $this->assertLessThan(
            strpos($content, 'Lomba Lama'),
            strpos($content, 'Lomba Terbaru'),
        );
    }

    public function test_detail_prestasi_menampilkan_seluruh_informasi(): void
    {
        $achievement = $this->achievement();

        $this->get(route('informasi.prestasi.show', $achievement))
            ->assertOk()
            ->assertSee('Lomba Renang')
            ->assertSee('Reska')
            ->assertSee('Nasional')
            ->assertSee('Yogyakarta')
            ->assertSee('29 September 2026');
    }

    public function test_detail_prestasi_hanya_menampilkan_prestasi_terpilih_tanpa_sidebar_dan_bagikan(): void
    {
        $selected = $this->achievement(['competition_name' => 'Lomba Terpilih']);
        $this->achievement(['competition_name' => 'Lomba Lain Yang Tidak Diminta']);

        $this->get(route('informasi.prestasi.show', $selected))
            ->assertOk()
            ->assertSee('Lomba Terpilih')
            ->assertDontSee('Lomba Lain Yang Tidak Diminta')
            ->assertDontSee('Prestasi Lainnya')
            ->assertDontSee('Semua Prestasi')
            ->assertDontSee('Bagikan');
    }

    public function test_footer_menghapus_teks_dibangun_dengan_laravel(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Dibangun dengan Laravel')
            ->assertSee('Seluruh hak cipta dilindungi.');
    }

    public function test_pencarian_prestasi_berdasarkan_tingkat(): void
    {
        $this->achievement(['competition_name' => 'Lomba Nasional', 'level' => 'Nasional']);
        $this->achievement(['competition_name' => 'Lomba Provinsi', 'level' => 'Provinsi']);

        $this->get(route('informasi.prestasi', ['level' => 'Nasional']))
            ->assertOk()
            ->assertSee('Lomba Nasional')
            ->assertDontSee('Lomba Provinsi');
    }
}
