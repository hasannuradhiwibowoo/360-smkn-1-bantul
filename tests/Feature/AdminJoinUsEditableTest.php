<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\StudyProgram;
use App\Models\Teacher;
use App\Models\User;
use App\Support\Admin\ResourceField;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Halaman Join Us harus benar-benar bisa diubah dari admin.
 *
 * Tes ini menutup satu kelas bug yang pernah lolos: kartu organisasi dibaca
 * dari config, sedangkan menu admin menulis ke tabel organizations. Menyimpan
 * di admin tampak berhasil — ada pesan sukses, tidak ada error — tetapi
 * halaman publik tidak berubah sama sekali. Render biasa tidak bisa menangkap
 * itu, karena halamannya memang tampil benar. Yang bisa menangkapnya hanya tes
 * yang mengubah data lewat rute admin lalu memeriksa halaman publiknya.
 */
class AdminJoinUsEditableTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    /* ------------------------------------------------------------------ */
    /* Organisasi */
    /* ------------------------------------------------------------------ */

    public function test_perubahan_organisasi_dari_admin_tampil_di_kartu_publik(): void
    {
        $this->seed();

        $organization = Organization::query()->active()->ordered()->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.organizations.update', $organization), [
                'name' => 'Organisasi Versi Admin',
                'abbreviation' => 'OVA',
                'badge' => 'Label Baru',
                'icon' => 'rocket',
                'description' => 'Deskripsi baru dari administrator.',
                'points' => "Poin pertama dari admin\nPoin kedua dari admin",
                'status' => Organization::STATUS_ACTIVE,
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee('Organisasi Versi Admin')
            ->assertSee('Label Baru')
            ->assertSee('Deskripsi baru dari administrator.')
            ->assertSee('Poin pertama dari admin')
            ->assertSee('Poin kedua dari admin');
    }

    /**
     * Poin benefit disimpan sebagai array, bukan ditempel ke deskripsi.
     *
     * Kalau keduanya digabung, kartu kehilangan struktur <li>-nya dan admin
     * tidak punya cara mengubah satu poin tanpa menyentuh deskripsi.
     */
    public function test_poin_organisasi_disimpan_sebagai_array(): void
    {
        $organization = Organization::create([
            'name' => 'Organisasi Uji',
            'slug' => 'organisasi-uji',
            'status' => Organization::STATUS_ACTIVE,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.organizations.update', $organization), [
                'name' => 'Organisasi Uji',
                'points' => "Satu\n\n  Dua  \nTiga",
                'status' => Organization::STATUS_ACTIVE,
            ])
            ->assertRedirect(route('admin.organizations.index'));

        // Baris kosong dibuang dan spasi di ujung dipangkas.
        $this->assertSame(
            ['Satu', 'Dua', 'Tiga'],
            $organization->fresh()->points,
        );
    }

    public function test_organisasi_nonaktif_hilang_dari_kartu_publik(): void
    {
        $this->seed();

        $organization = Organization::query()->active()->ordered()->firstOrFail();
        $this->get(route('join-us'))->assertOk()->assertSee($organization->name);

        $this->actingAs($this->admin())
            ->put(route('admin.organizations.update', $organization), [
                'name' => $organization->name,
                'status' => Organization::STATUS_INACTIVE,
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $this->get(route('join-us'))->assertOk()->assertDontSee($organization->name);
    }

    /**
     * Halaman /lainnya/organisasi memakai sumber data yang sama dengan kartu
     * organisasi di Join Us. Editan admin harus tampil di kedua halaman.
     */
    public function test_perubahan_organisasi_dari_admin_tampil_di_halaman_organisasi(): void
    {
        $this->seed();

        $organization = Organization::query()->active()->ordered()->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.organizations.update', $organization), [
                'name' => 'Organisasi Halaman Sendiri',
                'abbreviation' => 'OHS',
                'badge' => 'Label Halaman',
                'icon' => 'rocket',
                'description' => 'Deskripsi untuk halaman organisasi.',
                'points' => "Poin halaman satu\nPoin halaman dua",
                'status' => Organization::STATUS_ACTIVE,
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $this->get(route('lainnya.organisasi'))
            ->assertOk()
            ->assertSee('Organisasi Halaman Sendiri')
            ->assertSee('Label Halaman')
            ->assertSee('Deskripsi untuk halaman organisasi.')
            ->assertSee('Poin halaman satu')
            ->assertSee('Poin halaman dua');
    }

    public function test_halaman_organisasi_menyembunyikan_organisasi_nonaktif(): void
    {
        $this->seed();

        $organization = Organization::query()->active()->ordered()->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.organizations.update', $organization), [
                'name' => $organization->name,
                'status' => Organization::STATUS_INACTIVE,
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $this->get(route('lainnya.organisasi'))
            ->assertOk()
            ->assertDontSee($organization->name);
    }

    /**
     * Database kosong tidak boleh membuat bagian organisasi hilang.
     *
     * Nilai config dipakai sebagai cadangan, jadi halaman tetap tampil seperti
     * semula sebelum admin menyentuh apa pun.
     */
    public function test_kartu_organisasi_tetap_tampil_saat_tabel_kosong(): void
    {
        $this->assertSame(0, Organization::query()->count());

        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee('OSIS (Organisasi Siswa Intra Sekolah)')
            ->assertSee('Sertifikat Pengurus OSIS resmi untuk jalur prestasi');
    }

    /**
     * Poin benefit tidak boleh ikut menempel di deskripsi kartu.
     *
     * Bentuk lama menyimpan poin di ujung kolom description. Karena kartu
     * merender poin sebagai daftar bertitik DAN menampilkan description
     * sebagai paragraf, baris semacam itu membuat tiap poin muncul dua kali.
     * Bug ini pernah lolos ke database produksi karena hasil seeding lama
     * tidak ikut diperbaiki ketika seeder-nya dibetulkan.
     */
    public function test_poin_benefit_tidak_menempel_di_deskripsi_kartu(): void
    {
        $this->seed();

        $html = $this->get(route('join-us'))->assertOk()->getContent();

        foreach (Organization::query()->active()->get() as $organization) {
            $this->assertNotEmpty($organization->points, "Poin {$organization->slug} kosong.");

            foreach ($organization->points as $point) {
                $this->assertStringNotContainsString(
                    $point,
                    (string) $organization->description,
                    "Poin \"{$point}\" masih menempel di deskripsi {$organization->slug}.",
                );
            }
        }

        // Dan deskripsi yang tercemar itu memang tidak ikut terkirim ke halaman.
        $this->assertStringNotContainsString(
            'pilar kepemimpinan siswa. Pengalaman kepemimpinan',
            $html,
            'Deskripsi kartu masih menyambung ke poin benefit.',
        );
    }

    /* ------------------------------------------------------------------ */
    /* Jurusan */
    /* ------------------------------------------------------------------ */

    public function test_perubahan_jurusan_dari_admin_tampil_di_kartu_publik(): void
    {
        $this->seed();

        $program = StudyProgram::query()->ordered()->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.study-programs.update', $program), [
                'name' => 'Jurusan Versi Admin',
                'short_name' => 'JVA',
                'icon' => 'flask',
                'description' => 'Deskripsi jurusan dari admin.',
                'what_is_learned' => "Materi pertama\nMateri kedua",
                'career_prospects' => "Profesi pertama\nProfesi kedua",
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee('Jurusan Versi Admin')
            ->assertSee('JVA')
            ->assertSee('Deskripsi jurusan dari admin.')
            ->assertSee('Materi pertama')
            ->assertSee('Materi kedua')
            ->assertSee('Profesi pertama')
            ->assertSee('Profesi kedua');
    }

    public function test_daftar_jurusan_disimpan_sebagai_array(): void
    {
        $program = StudyProgram::create(['name' => 'Jurusan Uji', 'short_name' => 'JU']);

        $this->actingAs($this->admin())
            ->put(route('admin.study-programs.update', $program), [
                'name' => 'Jurusan Uji',
                'what_is_learned' => "A\nB\nC",
                'career_prospects' => "X\nY",
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $program->refresh();

        $this->assertSame(['A', 'B', 'C'], $program->what_is_learned);
        $this->assertSame(['X', 'Y'], $program->career_prospects);
    }

    public function test_jurusan_nonaktif_hilang_dari_daftar_kartu(): void
    {
        $this->seed();

        $program = StudyProgram::query()->ordered()->firstOrFail();

        $this->assertSame(8, substr_count($this->jurusanSection(), '<article class="jurusan-detail-card"'));

        $this->actingAs($this->admin())
            ->put(route('admin.study-programs.update', $program), [
                'name' => $program->name,
                'short_name' => $program->short_name,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $section = $this->jurusanSection();

        $this->assertSame(7, substr_count($section, '<article class="jurusan-detail-card"'));
        $this->assertStringNotContainsString($program->name, $section);
    }

    /**
     * Potongan HTML bagian kartu jurusan saja.
     *
     * Pemeriksaan dibatasi ke section ini, bukan seluruh dokumen, karena nama
     * jurusan juga muncul di dropdown navbar yang sumbernya masih config
     * statis. assertDontSee pada seluruh halaman akan gagal walaupun kartunya
     * memang sudah hilang dari daftar.
     */
    private function jurusanSection(): string
    {
        $html = $this->get(route('join-us'))->assertOk()->getContent();

        $start = strpos($html, 'id="join-jurusan"');

        $this->assertNotFalse($start, 'Section jurusan tidak ditemukan di halaman Join Us.');

        $end = strpos($html, '</section>', $start);

        return substr($html, $start, $end - $start);
    }

    /* ------------------------------------------------------------------ */
    /* Guru kejuruan */
    /* ------------------------------------------------------------------ */

    public function test_guru_kejuruan_dari_admin_tampil_di_dalam_kartu_jurusan(): void
    {
        $this->seed();

        $program = StudyProgram::query()->ordered()->firstOrFail();
        $teacher = Teacher::query()->kejuruan()->where('study_program_id', $program->id)->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.teachers.update', $teacher), [
                'name' => 'Guru Kejuruan Versi Admin, S.Kom.',
                'category' => Teacher::CATEGORY_KEJURUAN,
                'study_program_id' => $program->id,
                'position' => 'Wali Kelas XII',
                'expertise' => 'pengujian perangkat lunak dan otomasi.',
                'description' => 'Biografi baru dari administrator.',
                'is_active' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee('Guru Kejuruan Versi Admin, S.Kom.')
            ->assertSee('Wali Kelas XII')
            ->assertSee('pengujian perangkat lunak dan otomasi.')
            ->assertSee('Biografi baru dari administrator.');
    }

    public function test_guru_kejuruan_nonaktif_hilang_dari_dek_jurusan(): void
    {
        $this->seed();

        $teacher = Teacher::query()->kejuruan()->firstOrFail();
        $this->get(route('join-us'))->assertOk()->assertSee($teacher->name);

        $this->actingAs($this->admin())
            ->put(route('admin.teachers.update', $teacher), [
                'name' => $teacher->name,
                'category' => Teacher::CATEGORY_KEJURUAN,
                'study_program_id' => $teacher->study_program_id,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $this->get(route('join-us'))->assertOk()->assertDontSee($teacher->name);
    }

    /* ------------------------------------------------------------------ */
    /* Struktur kartu */
    /* ------------------------------------------------------------------ */

    /**
     * Seluruh kartu yang tadinya ditulis di dalam Blade sekarang berasal dari
     * database, dan jumlahnya harus tetap sama persis dengan desain aslinya.
     */
    public function test_jumlah_kartu_sesuai_desain_asli(): void
    {
        $this->seed();

        $html = $this->get(route('join-us'))->assertOk()->getContent();

        $this->assertSame(8, preg_match_all('/<article class="jurusan-detail-card"/', $html));
        $this->assertSame(8, preg_match_all('/<div class="teacher-deck" data-teacher-deck>/', $html));
        $this->assertSame(24, preg_match_all('/<article class="teacher-card"/', $html));
        $this->assertSame(7, preg_match_all('/<(?:article|div) class="org-card/', $html));
        $this->assertSame(1, preg_match_all('/org-card-featured/', $html));
        // Jumlah kartu normada mengikuti guru normada aktif hasil seeder, bukan
        // angka tetap: seeder kini memakai data guru asli yang jumlahnya bisa
        // berubah, dan yang penting setiap guru aktif benar-benar punya kartu.
        $this->assertSame(
            Teacher::query()->normada()->active()->count(),
            preg_match_all('/<article class="normada-card"/', $html),
        );
    }

    /**
     * Kartu pertama pada tiap dek harus data-pos="0", karena JavaScript
     * memakai penanda itu untuk menentukan kartu terdepan.
     */
    public function test_kartu_pertama_tiap_dek_berposisi_nol(): void
    {
        $this->seed();

        $html = $this->get(route('join-us'))->assertOk()->getContent();

        $this->assertSame(
            preg_match_all('/<div class="teacher-deck" data-teacher-deck>/', $html),
            preg_match_all('/<article class="teacher-card" data-pos="0">/', $html),
        );
    }

    /* ------------------------------------------------------------------ */
    /* Konversi daftar */
    /* ------------------------------------------------------------------ */

    public function test_konversi_teks_ke_daftar_membuang_baris_kosong(): void
    {
        $this->assertSame(['a', 'b'], ResourceField::stringToList("a\n\n  b  \n"));
        $this->assertSame(['a', 'b'], ResourceField::stringToList(['a', ' b ', '']));
        $this->assertSame([], ResourceField::stringToList(null));
        $this->assertSame([], ResourceField::stringToList('   '));
    }

    public function test_konversi_daftar_ke_teks_satu_item_per_baris(): void
    {
        $this->assertSame("a\nb", ResourceField::listToString(['a', 'b']));
        $this->assertSame('', ResourceField::listToString([]));
    }
}
