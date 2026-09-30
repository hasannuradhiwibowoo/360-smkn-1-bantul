<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Mata pelajaran sebagai data: CRUD admin dan chip filter halaman publik.
 *
 * Chip filter di bagian Guru Normada dulu ditulis tetap di Blade, sementara
 * namanya yang sebenarnya ada di tabel subjects. Dua hal itu bisa berbeda
 * tanpa ada yang menyadarinya — dan begitu berbeda, chip tidak lagi cocok
 * dengan kartu guru mana pun, sehingga mengkliknya selalu menampilkan keadaan
 * kosong. Tes paritas di bawah yang menjaga keduanya tetap satu sumber.
 */
class AdminSubjectTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    /**
     * Nilai data-subject tiap chip di bagian Guru Normada, sesuai urutan tampil.
     *
     * @return list<string>
     */
    private function chipSubjects(string $html): array
    {
        preg_match('/id="normada-chips">(.*?)<\/div>/s', $html, $section);

        preg_match_all('/data-subject="([^"]*)"/', $section[1] ?? '', $matches);

        // Blade meng-escape "&" menjadi "&amp;" di atribut. Browser
        // mengembalikannya saat getAttribute() dipanggil, dan itulah yang
        // dibandingkan join-us.js — jadi di sini pun dikembalikan dulu.
        return array_map(
            fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            $matches[1],
        );
    }

    /**
     * Nilai data-subject tiap kartu guru normada, sesuai urutan tampil.
     *
     * @return list<string>
     */
    private function cardSubjects(string $html): array
    {
        preg_match('/id="normada-teachers-container".*?id="normada-empty-state"/s', $html, $section);

        preg_match_all('/<article class="normada-card" data-subject="([^"]*)"/', $section[0] ?? '', $matches);

        return array_map(
            fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            $matches[1],
        );
    }

    /* ------------------------------------------------------------------ */
    /* Paritas chip dengan data                                            */
    /* ------------------------------------------------------------------ */

    /**
     * Urutan dan isi chip harus persis sama dengan desain aslinya.
     *
     * Ini satu-satunya tes yang menangkap kolom sort_order/icon/chip_label yang
     * gagal terisi. Pemeriksaan dengan mata tidak bisa: kalau sort_order
     * tertinggal 0 pada semua baris, urutannya jatuh ke id — dan untuk database
     * hasil seeder urutan itu kebetulan sama dengan urutan yang benar.
     */
    public function test_chip_filter_sesuai_urutan_desain_asli(): void
    {
        $this->seed();

        $html = $this->get(route('join-us'))->assertOk()->getContent();

        $this->assertSame([
            'all',
            'Bahasa Indonesia',
            'Bahasa Jawa',
            'Bahasa Inggris',
            'Matematika',
            'PJOK / Olahraga',
            'Pendidikan Agama',
            'PPKn & Sejarah',
            'IPAS & Seni Budaya',
        ], $this->chipSubjects($html));
    }

    /**
     * Ikon dan teks pendek tiap chip juga ikut dari database.
     */
    public function test_chip_memakai_ikon_dan_teks_pendek_dari_tabel(): void
    {
        $this->seed();

        $html = $this->get(route('join-us'))->assertOk()->getContent();

        // Tujuh chip pertama memakai namanya sendiri sebagai teks.
        $this->assertStringContainsString('fa-solid fa-book"></i> Bahasa Indonesia', $html);
        $this->assertStringContainsString('fa-solid fa-volleyball"></i> PJOK / Olahraga', $html);
        $this->assertStringContainsString('fa-solid fa-landmark"></i> PPKn &amp; Sejarah', $html);

        // Chip terakhir memakai teks pendek, tapi nilai pencocokannya tetap
        // nama panjang — kalau tidak, chip ini tidak akan pernah cocok dengan
        // kartu guru mana pun.
        $this->assertStringContainsString('data-subject="IPAS &amp; Seni Budaya"', $html);
        $this->assertStringContainsString('fa-solid fa-palette"></i> IPAS &amp; Seni', $html);
    }

    public function test_menonaktifkan_guru_menghilangkan_chip_mapelnya(): void
    {
        $this->seed();

        // Matematika hanya dipegang satu guru, jadi menonaktifkannya harus
        // menghilangkan chip itu seluruhnya — bukan menyisakan chip yang
        // selalu menampilkan keadaan kosong.
        $guru = Teacher::query()->normada()->whereHas(
            'subject',
            fn ($query) => $query->where('name', 'Matematika'),
        )->firstOrFail();

        $this->assertContains('Matematika', $this->chipSubjects(
            $this->get(route('join-us'))->getContent(),
        ));

        $this->actingAs($this->admin())
            ->put(route('admin.teachers.update', $guru), [
                'name' => $guru->name,
                'category' => Teacher::CATEGORY_NORMADA,
                'subject_id' => $guru->subject_id,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $this->assertNotContains('Matematika', $this->chipSubjects(
            $this->get(route('join-us'))->getContent(),
        ));
    }

    /**
     * Setiap chip harus punya kartu, dan setiap kartu harus punya chip.
     *
     * Inilah invarian yang membuat chip filter berguna. Kalau sebuah mapel
     * punya chip tapi tidak ada kartunya, mengklik chip itu selalu
     * menampilkan keadaan kosong — persis bug yang tes ini jaga. Sebaliknya,
     * kartu tanpa chip berarti guru itu hanya muncul di bawah "Semua Guru".
     */
    public function test_setiap_chip_punya_kartu_dan_setiap_kartu_punya_chip(): void
    {
        $this->seed();

        $html = $this->get(route('join-us'))->assertOk()->getContent();

        $chips = $this->chipSubjects($html);
        $kartu = $this->cardSubjects($html);

        // "all" adalah tombol reset, bukan mapel — tidak punya kartu sendiri.
        $chips = array_values(array_diff($chips, ['all']));

        $this->assertNotEmpty($chips);
        $this->assertNotEmpty($kartu);

        foreach ($chips as $chip) {
            $this->assertContains($chip, $kartu, "Chip \"{$chip}\" tidak punya kartu guru.");
        }

        foreach (array_unique($kartu) as $mapel) {
            $this->assertContains($mapel, $chips, "Kartu bermapel \"{$mapel}\" tidak punya chip.");
        }
    }

    /**
     * Mapel baru belum punya chip sampai ada guru yang memakainya.
     *
     * Ini yang membedakan chip "hidup" dari daftar mapel: chip yang tidak
     * punya kartu selalu menampilkan keadaan kosong, jadi lebih baik tidak
     * ditampilkan sama sekali. Begitu satu guru memakai mapel itu, chip-nya
     * muncul — di urutan paling kanan karena sort_order-nya paling besar.
     */
    public function test_mapel_baru_belum_punya_chip_sampai_dipakai_guru(): void
    {
        $this->seed();

        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.subjects.store'), [
                'name' => 'Informatika',
                'chip_label' => 'Informatika',
                'sort_order' => 9,
                'icon' => 'code',
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $informatika = Subject::query()->where('name', 'Informatika')->firstOrFail();

        $chips = $this->chipSubjects($this->get(route('join-us'))->getContent());

        $this->assertNotContains('Informatika', $chips, 'Mapel tanpa guru seharusnya belum punya chip.');

        // Pindahkan satu guru ke mapel baru itu.
        $guru = Teacher::query()->normada()->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.teachers.update', $guru), [
                'name' => $guru->name,
                'category' => Teacher::CATEGORY_NORMADA,
                'subject_id' => $informatika->id,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $html = $this->get(route('join-us'))->assertOk()->getContent();
        $chips = $this->chipSubjects($html);

        $this->assertContains('Informatika', $chips);
        $this->assertSame('Informatika', end($chips), 'Chip berurutan paling besar harus paling kanan.');

        // Dan chip itu benar-benar punya kartu, bukan chip kosong.
        $this->assertContains('Informatika', $this->cardSubjects($html));
    }

    /* ------------------------------------------------------------------ */
    /* CRUD admin                                                          */
    /* ------------------------------------------------------------------ */

    public function test_admin_dapat_menambah_mata_pelajaran(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.subjects.store'), [
                'name' => 'Informatika',
                'chip_label' => 'Informatika',
                'sort_order' => 9,
                'icon' => 'code',
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $subject = Subject::query()->where('name', 'Informatika')->firstOrFail();

        $this->assertSame(9, $subject->sort_order);
        $this->assertSame('code', $subject->icon);
        // Slug dibuat otomatis dari nama oleh scope di model.
        $this->assertSame('informatika', $subject->slug);
    }

    public function test_admin_dapat_mengubah_nama_dan_urutan_mapel(): void
    {
        $this->seed();

        $subject = Subject::query()->where('name', 'Bahasa Jawa')->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.subjects.update', $subject), [
                'name' => 'Bahasa Daerah',
                'sort_order' => 8,
                'icon' => 'scroll',
            ])
            ->assertRedirect(route('admin.subjects.index'));

        $subject->refresh();

        $this->assertSame('Bahasa Daerah', $subject->name);
        $this->assertSame(8, $subject->sort_order);

        // Nama di chip ikut berubah, dan kartu guru yang memakainya tetap
        // punya data-subject yang sama sehingga pencocokannya tetap bekerja.
        $html = $this->get(route('join-us'))->assertOk()->getContent();

        $this->assertContains('Bahasa Daerah', $this->chipSubjects($html));
        $this->assertNotContains('Bahasa Jawa', $this->chipSubjects($html));

        // Sisi kartunya juga harus ikut: kalau hanya chip yang berubah,
        // chip "Bahasa Daerah" tidak akan cocok dengan kartu mana pun dan
        // mengkliknya selalu menampilkan keadaan kosong.
        $this->assertContains('Bahasa Daerah', $this->cardSubjects($html));
        $this->assertNotContains('Bahasa Jawa', $this->cardSubjects($html));
    }

    public function test_urutan_chip_mengikuti_kolom_sort_order(): void
    {
        $this->seed();

        $subject = Subject::query()->where('name', 'Bahasa Jawa')->firstOrFail();
        $subject->forceFill(['sort_order' => 99])->save();

        $chips = $this->chipSubjects($this->get(route('join-us'))->getContent());

        $this->assertSame('Bahasa Jawa', end($chips));
    }

    /* ------------------------------------------------------------------ */
    /* Penjaga hapus                                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Menghapus mapel yang masih dipakai guru harus ditolak.
     *
     * Kolom teachers.subject_id memakai nullOnDelete, jadi tanpa penjaga ini
     * guru-gurunya diam-diam kehilangan mapel: kartunya tetap tampil, tapi
     * badge mapelnya hilang dan kartu itu tidak lagi cocok dengan chip mana
     * pun. Kerusakannya tidak terlihat dari panel admin sama sekali.
     */
    public function test_mapel_yang_masih_dipakai_tidak_bisa_dihapus(): void
    {
        $this->seed();

        $subject = Subject::query()->where('name', 'Matematika')->firstOrFail();
        $jumlahGuru = $subject->teachers()->count();

        $this->assertGreaterThan(0, $jumlahGuru);

        $this->actingAs($this->admin())
            ->delete(route('admin.subjects.destroy', $subject))
            ->assertRedirect()
            ->assertSessionHas('error', fn (string $pesan): bool => str_contains($pesan, (string) $jumlahGuru));

        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);
        // Guru-gurunya tidak boleh ikut kehilangan mapelnya.
        $this->assertSame($jumlahGuru, $subject->teachers()->count());
    }

    public function test_mapel_yang_tidak_dipakai_bisa_dihapus(): void
    {
        $subject = Subject::query()->create(['name' => 'Mapel Kosong']);

        $this->actingAs($this->admin())
            ->delete(route('admin.subjects.destroy', $subject))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }

    /* ------------------------------------------------------------------ */
    /* Formulir guru                                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Pilihan mata pelajaran di formulir guru harus seurut dengan chip di
     * halaman publik, bukan alfabetis seperti bawaan pengurutan relasi.
     */
    public function test_pilihan_mapel_di_formulir_guru_mengikuti_urutan_chip(): void
    {
        $this->seed();

        $html = $this->actingAs($this->admin())
            ->get(route('admin.teachers.create'))
            ->assertOk()
            ->getContent();

        $posisi = [];

        foreach (Subject::query()->ordered()->pluck('name') as $nama) {
            $posisi[$nama] = strpos($html, '>'.e($nama).'</option>');
        }

        foreach ($posisi as $nama => $offset) {
            $this->assertNotFalse($offset, "Pilihan \"{$nama}\" tidak ada di formulir guru.");
        }

        $terurut = $posisi;
        asort($terurut);

        $this->assertSame(array_keys($posisi), array_keys($terurut));
    }
}
