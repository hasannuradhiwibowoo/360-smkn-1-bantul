<?php

namespace Tests\Feature;

use App\Models\PklPartner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Halaman /informasi/pkl: direktori dudi yang dibaca dari tabel pkl_partners.
 *
 * Yang dijaga tes ini:
 *
 * 1. Halaman benar-benar membaca tabel, bukan array PHP. Kalau querynya
 *    dikembalikan ke sumber statis, tes isi akan gagal.
 * 2. Urutan kartu mengikuti sort_order, karena itulah urutan yang dibaca admin.
 * 3. Dudi tanpa gambar memakai placeholder, bukan gambar rusak.
 */
class PklPartnerPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_pkl_menampilkan_dudi_dari_tabel_berdasarkan_urutan(): void
    {
        PklPartner::factory()->create([
            'name' => 'PT Kedua',
            'category' => 'PT',
            'address' => 'Jl. Kedua No.2',
            'description' => 'Deskripsi kedua.',
            'sort_order' => 2,
        ]);
        PklPartner::factory()->create([
            'name' => 'CV Pertama',
            'category' => 'CV',
            'address' => 'Jl. Pertama No.1',
            'description' => 'Deskripsi pertama.',
            'sort_order' => 1,
        ]);

        $this->get(route('informasi.pkl'))
            ->assertOk()
            ->assertSeeInOrder(['CV Pertama', 'PT Kedua'])
            ->assertSee('Jl. Pertama No.1')
            ->assertSee('Deskripsi pertama.');
    }

    /**
     * Route /informasi/pkl harus menang atas catch-all berita /{news:slug}.
     *
     * Kalau urutannya tertukar, URL ini diperlakukan sebagai slug berita dan
     * balasannya 404 — bukan halaman direktori.
     */
    public function test_route_pkl_tidak_tertangkap_sebagai_berita(): void
    {
        $this->get('/informasi/pkl')->assertOk();
    }

    public function test_dudi_tanpa_gambar_memakai_placeholder(): void
    {
        PklPartner::factory()->create(['name' => 'Tanpa Gambar', 'image' => null]);

        $this->get(route('informasi.pkl'))
            ->assertOk()
            ->assertSee(e(asset('images/placeholder.svg')), false);
    }
}
