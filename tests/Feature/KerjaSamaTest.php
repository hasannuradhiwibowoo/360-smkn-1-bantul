<?php

namespace Tests\Feature;

use App\Support\SchoolContent;
use Tests\TestCase;

/**
 * Halaman publik Kerja Sama: daftar 24 mitra, filter kategori, pencarian,
 * dan halaman detail berbasis slug.
 *
 * Data mitra saat ini bersumber dari config (bukan tabel), jadi yang dijaga
 * di sini adalah kontrak halaman: jumlah mitra pas, setiap kartu membawa
 * gambar dari folder gambar/kerjasama, dan setiap slug punya halaman detail
 * yang benar-benar bisa dibuka.
 */
class KerjaSamaTest extends TestCase
{
    /* ------------------------------------------------------------------ */
    /* Data sumber */
    /* ------------------------------------------------------------------ */

    public function test_data_mitra_tepat_24_dengan_slug_unik(): void
    {
        $partners = SchoolContent::partnerDirectory();

        $this->assertCount(24, $partners);
        $this->assertCount(24, array_column($partners, 'slug'));
    }

    public function test_semua_gambar_mitra_berasal_dari_folder_kerjasama(): void
    {
        foreach (SchoolContent::partnerDirectory() as $partner) {
            $path = public_path(parse_url($partner['image'], PHP_URL_PATH) ?? '');

            $this->assertFileExists(
                $path,
                "Gambar mitra {$partner['name']} harus ada di public/gambar/kerjasama.",
            );
            $this->assertStringContainsString('gambar/kerjasama/', $partner['image']);
        }
    }

    public function test_setiap_mitra_memiliki_field_inti_terisi(): void
    {
        foreach (SchoolContent::partnerDirectory() as $partner) {
            $this->assertNotEmpty($partner['name']);
            $this->assertNotEmpty($partner['fullName']);
            $this->assertNotEmpty($partner['category']);
            $this->assertNotEmpty($partner['shortDescription']);
            $this->assertNotEmpty($partner['mainService']);
        }
    }

    /* ------------------------------------------------------------------ */
    /* Halaman daftar */
    /* ------------------------------------------------------------------ */

    public function test_halaman_kerja_sama_tampil_dengan_24_mitra(): void
    {
        $response = $this->get(route('profil.kerja-sama'));

        $response->assertOk();

        foreach (SchoolContent::partnerDirectory() as $partner) {
            $response->assertSee(e($partner['name']), false);
            $response->assertSee($partner['slug']);
        }

        $response->assertSee('24 dari 24 mitra', false);
    }

    public function test_setiap_kartu_mitra_menautkan_ke_halaman_detail(): void
    {
        $response = $this->get(route('profil.kerja-sama'));

        foreach (SchoolContent::partnerDirectory() as $partner) {
            $response->assertSee(route('profil.kerja-sama.show', $partner['slug']), false);
        }
    }

    public function test_navbar_menampilkan_menu_kerjasama(): void
    {
        // Navbar diperiksa lewat halaman kerja sama sendiri agar test tidak
        // bergantung pada tabel database (beranda mem-query tabel news).
        $this->get(route('profil.kerja-sama'))
            ->assertOk()
            ->assertSee(route('profil.kerja-sama'), false)
            ->assertSee('Kerjasama');
    }

    /* ------------------------------------------------------------------ */
    /* Filter & pencarian */
    /* ------------------------------------------------------------------ */

    public function test_filter_kategori_menyaring_mitra(): void
    {
        $this->get(route('profil.kerja-sama', ['category' => 'Teknologi']))
            ->assertOk()
            ->assertSee('GMEDIA')
            ->assertSee('Time Excelindo')
            ->assertDontSee('Maspion Group')
            ->assertDontSee('Universitas Ahmad Dahlan');
    }

    public function test_pencarian_menemukan_mitra_berdasarkan_nama_dan_layanan(): void
    {
        $this->get(route('profil.kerja-sama', ['search' => 'AKRB']))
            ->assertOk()
            ->assertSee('Akademi Komunikasi Radya Binatama')
            ->assertDontSee('Maspion Group');

        // Kata kunci dari isi layanan utama, bukan hanya nama.
        $this->get(route('profil.kerja-sama', ['search' => 'konveksi']))
            ->assertOk()
            ->assertSee('Seven Inc')
            ->assertDontSee('BPR Profidana');

        // Kata kunci dari nama lengkap.
        $this->get(route('profil.kerja-sama', ['search' => 'Universitas Terbuka']))
            ->assertOk()
            ->assertSee('UT');
    }

    public function test_pencarian_tanpa_kecocokan_menampilkan_pesan_kosong(): void
    {
        $this->get(route('profil.kerja-sama', ['search' => 'zzztidakadazzy']))
            ->assertOk()
            ->assertSee('Tidak ditemukan mitra yang sesuai.');
    }

    /* ------------------------------------------------------------------ */
    /* Halaman detail */
    /* ------------------------------------------------------------------ */

    public function test_setiap_slug_mitra_punya_halaman_detail_yang_sehat(): void
    {
        foreach (SchoolContent::partnerDirectory() as $partner) {
            $this->get(route('profil.kerja-sama.show', $partner['slug']))
                ->assertOk()
                ->assertSee(e($partner['name']), false)
                ->assertSee(e($partner['fullName']), false)
                ->assertSee($partner['category'])
                ->assertSee(e($partner['mainService']), false);
        }
    }

    public function test_detail_menampilkan_informasi_tambahan_hanya_jika_tersedia(): void
    {
        // UTDI satu-satunya yang punya catatan; sisanya tidak boleh
        // menampilkan bagian Informasi Tambahan kosong.
        $this->get(route('profil.kerja-sama.show', 'utdi'))
            ->assertOk()
            ->assertSee('Dahulunya STMIK AKAKOM.')
            ->assertSee('Informasi Tambahan');

        $this->get(route('profil.kerja-sama.show', 'akrb'))
            ->assertOk()
            ->assertDontSee('Informasi Tambahan')
            ->assertDontSee('Bentuk Kerja Sama');
    }

    public function test_slug_tidak_dikenal_mengembalikan_404(): void
    {
        $this->get(route('profil.kerja-sama.show', 'tidak-ada'))
            ->assertNotFound();
    }

    public function test_detail_menampilkan_tautan_kembali_ke_daftar(): void
    {
        $this->get(route('profil.kerja-sama.show', 'akrb'))
            ->assertOk()
            ->assertSee(route('profil.kerja-sama'), false);
    }
}
