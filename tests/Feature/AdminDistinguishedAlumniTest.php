<?php

namespace Tests\Feature;

use App\Models\AlumniAchievement;
use App\Models\DistinguishedAlumni;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Lulusan Terbaik sebagai data: CRUD admin dan capaian yang dikelompokkan per alumni.
 *
 * Dua hal yang dijaga tes ini:
 *
 * 1. Halaman publiknya sudah membaca dari tabel distinguished_alumni sejak
 *    awal, jadi menambah alumni lewat admin harus langsung terlihat di sana.
 * 2. Pencapaian tidak punya halaman daftar sendiri — ia hidup di dalam satu
 *    alumni. Kalau penyaringannya hilang, daftar admin akan menampilkan capaian
 *    semua orang sekaligus, dan yang lebih buruk — form editnya akan
 *    membuka capaian alumni lain hanya dengan menukar angka di URL.
 */
class AdminDistinguishedAlumniTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    private function alumni(array $attributes = []): DistinguishedAlumni
    {
        return DistinguishedAlumni::query()->create([
            'name' => 'Budi Santoso',
            'graduation_year' => 2022,
            'major' => 'Rekayasa Perangkat Lunak',
            'status' => 'published',
            ...$attributes,
        ]);
    }

    private function achievement(DistinguishedAlumni $alumni, array $attributes = []): AlumniAchievement
    {
        return AlumniAchievement::query()->create([
            'distinguished_alumni_id' => $alumni->id,
            'title' => 'Juara 1 LKS',
            'category' => 'Kompetisi',
            // Kolomnya NOT NULL, jadi setiap alcanzado harus punya penjelasan.
            'description' => 'Contoh penjelasan pencapaian.',
            ...$attributes,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Halaman publik */
    /* ------------------------------------------------------------------ */

    /**
     * Inilah bug yang membuat halaman ini 500: tabelnya belum pernah dibuat
     * karena migration-nya tertinggal, sehingga setiap query langsung lempar
     * SQLSTATE 42S02. Tes ini gagal kalau tabelnya hilang.
     */
    public function test_halaman_publik_lulusan_terbaik_tidak_error(): void
    {
        $this->alumni();

        $this->get(route('informasi.lulusan-terbaik'))->assertOk();
    }

    public function test_alumni_ditambahkan_lewat_admin_muncul_di_halaman_publik(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.distinguished-alumni.store'), [
                'name' => 'Siti Rahma',
                'graduation_year' => 2021,
                'current_position' => 'Network Engineer',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.distinguished-alumni.index'));

        $this->get(route('informasi.lulusan-terbaik'))
            ->assertOk()
            ->assertSee('Siti Rahma');
    }

    /**
     * Draft tidak boleh bocor ke publik.
     *
     * Statusnya ada justru supaya staf bisa menyiapkan dulu alumni yang
     * fotonya belum siap. Kalau draft ikut tampil, placeholder foto dan nama
     * placeholder akan tayang lebih dulu.
     */
    public function test_alumni_berstatus_draft_tidak_muncul_di_halaman_publik(): void
    {
        $this->alumni(['name' => 'Sudah Terbit']);
        $this->alumni(['name' => 'Masih Draft', 'status' => 'draft']);

        $this->get(route('informasi.lulusan-terbaik'))
            ->assertOk()
            ->assertSee('Sudah Terbit')
            ->assertDontSee('Masih Draft');
    }

    /* ------------------------------------------------------------------ */
    /* CRUD admin */
    /* ------------------------------------------------------------------ */

    public function test_admin_dapat_menambah_alumni_lengkap_dengan_jurusan(): void
    {
        $program = StudyProgram::query()->create([
            'name' => 'Rekayasa Perangkat Lunak',
            'short_name' => 'RPL',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.distinguished-alumni.store'), [
                'name' => 'Budi Santoso',
                'graduation_year' => 2022,
                'study_program_id' => $program->id,
                'current_position' => 'Software Engineer',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.distinguished-alumni.index'));

        $alumni = DistinguishedAlumni::query()->where('name', 'Budi Santoso')->firstOrFail();

        $this->assertSame($program->id, $alumni->study_program_id);
        $this->assertSame(2022, $alumni->graduation_year);
        $this->assertSame('published', $alumni->status);

        // Slug harus otomatis, karena halaman publik memakai URL berdasarkan slug.
        $this->assertSame('budi-santoso', $alumni->slug);
    }

    /**
     * Dua alumni bernama sama tetap harus punya slug berbeda.
     *
     * Kolom slug punya unique index. Kalau ini bocor, simpan alumni kedua akan
     * gagal dengan error database mentah yang tidak menjelaskan apa pun ke staf.
     */
    public function test_slug_alumni_yang_namadanya_sama_tetap_unik(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.distinguished-alumni.store'), [
            'name' => 'Budi Santoso',
            'status' => 'published',
        ]);

        $this->actingAs($admin)->post(route('admin.distinguished-alumni.store'), [
            'name' => 'Budi Santoso',
            'status' => 'published',
        ]);

        $slugs = DistinguishedAlumni::query()->pluck('slug')->all();

        $this->assertCount(2, $slugs);
        $this->assertSame($slugs, array_unique($slugs));
    }

    public function test_admin_dapat_mengubah_alumni(): void
    {
        $alumni = $this->alumni();

        $this->actingAs($this->admin())
            ->put(route('admin.distinguished-alumni.update', $alumni), [
                'name' => 'Budi Santoso Jr',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.distinguished-alumni.index'));

        $this->assertSame('Budi Santoso Jr', $alumni->refresh()->name);
    }

    /**
     * Menghapus alumni harus ikut menghapus pencapaiannya.
     *
     * Kolomnya cascade, jadi achievement yang tersisa akan jadi baris yatim
     * yang tidak pernah muncul di mana pun tapi tetap memblokir id alumni
     * yang kebetulan dipakai lagi.
     */
    public function test_menghapus_alumni_ikut_menghapus_pencapaiannya(): void
    {
        $alumni = $this->alumni();
        $achievement = $this->achievement($alumni);

        $this->actingAs($this->admin())
            ->delete(route('admin.distinguished-alumni.destroy', $alumni))
            ->assertRedirect();

        $this->assertDatabaseMissing('distinguished_alumni', ['id' => $alumni->id]);
        $this->assertDatabaseMissing('alumni_achievements', ['id' => $achievement->id]);
    }

    public function test_tamu_tidak_bisa_membuka_halaman_admin_alumni(): void
    {
        $this->get(route('admin.distinguished-alumni.index'))->assertRedirect(route('admin.login'));
    }

    /* ------------------------------------------------------------------ */
    /* Capaian: dikelompokkan per alumni */
    /* ------------------------------------------------------------------ */

    /**
     * Empat capaian, dua alumni. Halaman daftar hanya boleh memuat dua.
     *
     * Inilah penjaga utama dari route bersarang. Tanpa penyaringan
     * distinguished_alumni_id, daftar "capaian Budi" juga akan memuat capaian
     * Budi dan Siti sekaligus.
     */
    public function test_daftar_capaian_hanya_memuat_capaian_satu_alumni(): void
    {
        $budi = $this->alumni(['name' => 'Budi Santoso']);
        $siti = $this->alumni(['name' => 'Siti Rahma']);

        $this->achievement($budi, ['title' => 'Juara 1 LKS Progdas']);
        $this->achievement($budi, ['title' => 'Juara 2 LKS Jaringan']);
        $this->achievement($siti, ['title' => 'Sertifikasi Jaringan']);

        $html = $this->actingAs($this->admin())
            ->get(route('admin.distinguished-alumni.achievements.index', ['alumni' => $budi]))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Juara 1 LKS Progdas', $html);
        $this->assertStringContainsString('Juara 2 LKS Jaringan', $html);

        // Capaian Siti tidak boleh bocor ke daftar Budi.
        $this->assertStringNotContainsString('Sertifikasi Jaringan', $html);
        $this->assertStringContainsString('Total 2 data', $html);
    }

    /**
     * Pencapaian yang baru harus menempel pada alumni yang sedang dibuka.
     *
     * Kolom distinguished_alumni_id sengaja tidak ada di formulir. Kalau
     * form bisa mengisinya sendiri, seorang staf bisa menjatuhkan
     * pencapaian ke alumni yang salah tanpa pernah menyadarinya.
     */
    public function test_capaian_baru_otomatis_terhubung_ke_alumni_yang_dibuka(): void
    {
        $budi = $this->alumni(['name' => 'Budi Santoso']);
        $siti = $this->alumni(['name' => 'Siti Rahma']);

        $this->actingAs($this->admin())
            ->post(route('admin.distinguished-alumni.achievements.store', ['alumni' => $budi]), [
                'title' => 'Juara 1 LKS Progdas',
                'category' => 'Kompetisi',
                'level' => 'Nasional',
                'description' => 'Contoh penjelasan.',
            ])
            ->assertRedirect(route('admin.distinguished-alumni.achievements.index', ['alumni' => $budi]));

        $achievement = AlumniAchievement::query()->where('title', 'Juara 1 LKS Progdas')->firstOrFail();

        $this->assertSame($budi->id, $achievement->distinguished_alumni_id);
        $this->assertNotSame($siti->id, $achievement->distinguished_alumni_id);
    }

    /**
     * Capaian milik alumni lain harus 404 saat form editnya dibuka.
     *
     * Route bersarang membuat URL milik orang lain tidak bisa ditebak, tapi
     * achievement-1 milik Budi masih bisa disisipkan ke URL achievement milik
     * Siti. Tanpa penjaga di findModel(), id itu akan begitu saja diterima.
     */
    public function test_capaian_milik_alumni_lain_tidak_bisa_diedit(): void
    {
        $budi = $this->alumni(['name' => 'Budi Santoso']);
        $siti = $this->alumni(['name' => 'Siti Rahma']);

        $achievement = $this->achievement($budi, ['title' => 'Milik Budi']);

        $this->actingAs($this->admin())
            ->get(route('admin.distinguished-alumni.achievements.edit', ['alumni' => $siti, 'achievement' => $achievement]))
            ->assertNotFound();

        $this->actingAs($this->admin())
            ->put(route('admin.distinguished-alumni.achievements.update', ['alumni' => $siti, 'achievement' => $achievement]), [
                'title' => 'Berubah',
                'category' => 'Prestasi',
                'description' => 'Contoh penjelasan.',
            ])
            ->assertNotFound();

        $this->assertSame('Milik Budi', $achievement->refresh()->title);
    }

    public function test_capaian_bisa_diedit_lewat_url_yang_benar(): void
    {
        $budi = $this->alumni();
        $achievement = $this->achievement($budi, ['title' => 'Juara 1 LKS']);

        $this->actingAs($this->admin())
            ->put(route('admin.distinguished-alumni.achievements.update', ['alumni' => $budi, 'achievement' => $achievement]), [
                'title' => 'Juara 1 LKS Progdas',
                'category' => 'Kompetisi',
                'level' => 'Nasional',
                'description' => 'Contoh penjelasan.',
            ])
            ->assertRedirect(route('admin.distinguished-alumni.achievements.index', ['alumni' => $budi]));

        $this->assertSame('Juara 1 LKS Progdas', $achievement->refresh()->title);
    }

    /**
     * Semua URL di dalam halaman capaian harus menyebut alumni yang sama.
     *
     * Tombol "kembali" dan link "tambah" dibangun ulang oleh view generik.
     * Kalau parameter induknya hilang, staf akan mendarat di URL yang salah
     * dan mengira sedang mengelola capaian orang lain.
     */
    public function test_semua_url_di_halaman_capaian_menyebut_alumni_yang_benar(): void
    {
        $budi = $this->alumni();
        $siti = $this->alumni();

        $achievement = $this->achievement($budi, ['title' => 'Juara 1 LKS']);

        $html = $this->actingAs($this->admin())
            ->get(route('admin.distinguished-alumni.achievements.index', ['alumni' => $budi]))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString(
            route('admin.distinguished-alumni.achievements.create', ['alumni' => $budi]),
            $html,
        );

        $this->assertStringContainsString(
            route('admin.distinguished-alumni.achievements.edit', ['alumni' => $budi, 'achievement' => $achievement]),
            $html,
        );

        // URL milik Siti tidak boleh bocor ke halaman Budi.
        $this->assertStringNotContainsString(
            route('admin.distinguished-alumni.achievements.index', ['alumni' => $siti]),
            $html,
        );
    }

    /**
     * Hapus punya penjaga yang sama dengan form edit: capaian milik alumni lain
     * harus 404, bukan terhapus.
     *
     * URL hapus diambil dari form di halaman daftar, jadi menukar angka di URL
     * saja sudah cukup untuk menebak ID pencapaian orang lain. Tanpa
     * penyaringan di findModel(), request itu akan menghapus data orang lain.
     */
    public function test_capaian_milik_alumni_lain_tidak_bisa_dihapus(): void
    {
        $budi = $this->alumni(['name' => 'Budi Santoso']);
        $siti = $this->alumni(['name' => 'Siti Rahma']);

        $achievement = $this->achievement($budi, ['title' => 'Milik Budi']);

        $this->actingAs($this->admin())
            ->delete(route('admin.distinguished-alumni.achievements.destroy', ['alumni' => $siti, 'achievement' => $achievement]))
            ->assertNotFound();

        $this->assertDatabaseHas('alumni_achievements', ['id' => $achievement->id]);
    }

    public function test_capaian_bisa_dihapus_lewat_url_yang_benar(): void
    {
        $budi = $this->alumni();
        $achievement = $this->achievement($budi, ['title' => 'Juara 1 LKS']);

        $this->actingAs($this->admin())
            ->from(route('admin.distinguished-alumni.achievements.index', ['alumni' => $budi]))
            ->delete(route('admin.distinguished-alumni.achievements.destroy', ['alumni' => $budi, 'achievement' => $achievement]))
            ->assertRedirect(route('admin.distinguished-alumni.achievements.index', ['alumni' => $budi]));

        $this->assertDatabaseMissing('alumni_achievements', ['id' => $achievement->id]);
    }

    /**
     * Pencapaian yang baru ikut tampil di halaman detail publik alumni itu.
     */
    public function test_capaian_baru_muncul_di_halaman_detail_publik(): void
    {
        $alumni = $this->alumni();
        $this->achievement($alumni, ['title' => 'Juara 1 LKS Progdas']);

        $this->get(route('informasi.lulusan-terbaik.show', $alumni))
            ->assertOk()
            ->assertSee('Juara 1 LKS Progdas');
    }
}
