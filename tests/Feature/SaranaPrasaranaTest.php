<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\Admin\ResourceField;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Sarana Prasarana: daftar publik yang sekarang benar-benar dibaca dari tabel
 * facilities, plus CRUD adminnya.
 *
 * Dua hal yang dijaga tes ini:
 *
 * 1. Tabel facilities sudah ada sejak awal dan sudah dibaca HomeController,
 *    tapi tidak pernah diisi — sebelum ada seeder dan CRUD, halamannya kosong
 *    melompong padahal route-nya sehat. Tes ini gagal kalau query publiknya
 *    kembali ke sumber yang bukan tabel.
 * 2. Status menentukan apa yang tayang. Ruang yang sedang diperbaiki atau
 *    masih dibatasi tidak boleh muncul di halaman publik, padahal di admin
 *    tetap harus bisa dilihat dan diubah statusnya.
 */
class SaranaPrasaranaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    private function studyProgram(string $shortName = 'RPL'): StudyProgram
    {
        return StudyProgram::query()->create([
            'name' => 'Rekayasa Perangkat Lunak',
            'short_name' => $shortName,
        ]);
    }

    private function facility(array $attributes = []): Facility
    {
        return Facility::query()->create([
            'name' => 'Lab Komputer',
            'description' => 'Ruang praktik siswa.',
            'category' => 'Laboratorium',
            'location' => 'Gedung B',
            'status' => 'available',
            ...$attributes,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Halaman publik */
    /* ------------------------------------------------------------------ */

    public function test_halaman_publik_sarana_tidak_error(): void
    {
        $this->facility();

        $this->get(route('profil.sarana-prasarana'))->assertOk();
    }

    /**
     * Tanpa data sama sekali, halaman tetap harus 200 dengan pesan kosong —
     * bukan halaman kosong tanpa penjelasan dan bukan error.
     */
    public function test_halaman_publik_sarana_kosong_tetap_ramah(): void
    {
        $this->get(route('profil.sarana-prasarana'))
            ->assertOk()
            ->assertSee('Data sarana dan prasarana belum tersedia.');
    }

    /**
     * Hasil filter yang kosong harus Distinguished dari "belum ada data" —
     * keduanya menampilkan pesan berbeda supaya pengunjung tahu filternya
     * yang perlu di-reset, bukan situsnya yang belum diisi.
     */
    public function test_filter_yang_tidak_kecocokan_punya_pesan_berbeda(): void
    {
        $this->facility(['name' => 'Lab Komputer']);

        $this->get(route('profil.sarana-prasarana', ['search' => 'tidak ada yang seperti ini']))
            ->assertOk()
            ->assertSee('Tidak ditemukan fasilitas yang sesuai.')
            ->assertDontSee('Data sarana dan prasarana belum tersedia.');
    }

    public function test_fasilitas_tersedia_muncul_di_halaman_publik(): void
    {
        $this->facility(['name' => 'Lab Komputer']);
        $this->facility(['name' => 'Perpustakaan Sekolah', 'category' => 'Perpustakaan']);

        $this->get(route('profil.sarana-prasarana'))
            ->assertOk()
            ->assertSee('Lab Komputer')
            ->assertSee('Perpustakaan Sekolah');
    }

    /**
     * Status 'maintenance' dan 'limited' disembunyikan dari publik.
     *
     * Fasilitasnya masih ada di database dan masih terlihat di admin. Kalau
     * scope available() ini hilang, ruang yang sedang rusak tidak bisa
     * disembunyikan hanya dengan mengubah status lewat form admin.
     */
    public function test_fasilitas_yang_dalam_perbaikan_tidak_muncul_di_halaman_publik(): void
    {
        $this->facility(['name' => 'Lab Komputer']);
        $this->facility(['name' => 'Lapangan Basket', 'status' => 'maintenance']);
        $this->facility(['name' => 'Ruang Musik', 'status' => 'limited']);

        $this->get(route('profil.sarana-prasarana'))
            ->assertOk()
            ->assertSee('Lab Komputer')
            ->assertDontSee('Lapangan Basket')
            ->assertDontSee('Ruang Musik');
    }

    /**
     * Fasilitas non-tersedia tetap bisa ditemukan lewat admin, supaya staf
     * bisa mengubahnya kembali saat sudah diperbaiki.
     */
    public function test_admin_tetap_melihat_fasilitas_non_tersedia(): void
    {
        $this->facility(['name' => 'Lapangan Basket', 'status' => 'maintenance']);

        $this->actingAs($this->admin())
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Lapangan Basket');
    }

    public function test_pencarian_publik_menyaring_fasilitas(): void
    {
        $this->facility(['name' => 'Lab Komputer']);
        $this->facility(['name' => 'Perpustakaan Sekolah', 'category' => 'Perpustakaan']);

        $this->get(route('profil.sarana-prasarana', ['search' => 'Perpustakaan']))
            ->assertOk()
            ->assertSee('Perpustakaan Sekolah')
            ->assertDontSee('Lab Komputer');
    }

    public function test_filter_kategori_publik_menyaring_fasilitas(): void
    {
        $this->facility(['name' => 'Lab Komputer', 'category' => 'Laboratorium']);
        $this->facility(['name' => 'Perpustakaan Sekolah', 'category' => 'Perpustakaan']);

        $this->get(route('profil.sarana-prasarana', ['category' => 'Perpustakaan']))
            ->assertOk()
            ->assertSee('Perpustakaan Sekolah')
            ->assertDontSee('Lab Komputer');
    }

    /**
     * Program keahlian menyaring lewat pivot, bukan lewat kolom teks.
     *
     * Satu laboratorium dipakai lebih dari satu jurusan, jadi filter inilah
     * yang membuat prodi RPL bisa melihat lab yang dipakainya tanpa menyalin
     * data facility per jurusan.
     */
    public function test_filter_program_keahlian_menyaring_lewat_pivot(): void
    {
        $rpl = $this->studyProgram('RPL');
        $tkj = StudyProgram::query()->create([
            'name' => 'Teknik Komputer dan Jaringan',
            'short_name' => 'TKJ',
        ]);

        $shared = $this->facility(['name' => 'Lab Jaringan Bersama']);
        $shared->studyPrograms()->sync([$rpl->id, $tkj->id]);

        $rplOnly = $this->facility(['name' => 'Studio Animasi RPL']);
        $rplOnly->studyPrograms()->sync([$rpl->id]);

        $this->facility(['name' => 'Ruang Musik']);
        $this->facility(['name' => 'Lapangan Utama']);

        $this->get(route('profil.sarana-prasarana', ['program' => $rpl->id]))
            ->assertOk()
            ->assertSee('Lab Jaringan Bersama')
            ->assertSee('Studio Animasi RPL')
            ->assertDontSee('Lapangan Utama');
    }

    /**
     * Program keahlian yang tidak dipakai fasilitas mana pun tidak boleh
     * membuat halaman error — hanya boleh mengembalikan daftar kosong.
     */
    public function test_program_keahlian_tidak_dipakai_tidak_membuat_error(): void
    {
        $program = $this->studyProgram('DKV');

        $this->facility(['name' => 'Lab Komputer']);

        $this->get(route('profil.sarana-prasarana', ['program' => $program->id]))
            ->assertOk()
            ->assertDontSee('Lab Komputer');
    }

    /* ------------------------------------------------------------------ */
    /* CRUD admin */
    /* ------------------------------------------------------------------ */

    public function test_admin_dapat_menambah_fasilitas_lengkap_dengan_jurusan(): void
    {
        $program = $this->studyProgram();

        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Lab Komputer',
                'description' => 'Ruang praktik siswa.',
                'category' => 'Laboratorium',
                'location' => 'Gedung B',
                'study_program_ids' => [$program->id],
                'sort_order' => 5,
                'status' => 'available',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Lab Komputer')->firstOrFail();

        $this->assertSame('Laboratorium', $facility->category);
        $this->assertSame(5, $facility->sort_order);
        $this->assertSame([$program->id], $facility->studyPrograms()->pluck('study_programs.id')->all());
    }

    /**
     * Fasilitas tanpa jurusan diperbolehkan — ruang kelas dipakai semua prodi.
     */
    public function test_fasilitas_bisa_dibuat_tanpa_jurusan(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Ruang Kelas XI',
                'category' => 'Ruang kelas',
                'status' => 'available',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Ruang Kelas XI')->firstOrFail();

        $this->assertCount(0, $facility->studyPrograms);
    }

    public function test_admin_dapat_mengubah_fasilitas(): void
    {
        $facility = $this->facility();

        $this->actingAs($this->admin())
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Lab Komputer Utama',
                'category' => 'Laboratorium',
                'status' => 'maintenance',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();

        $this->assertSame('Lab Komputer Utama', $facility->name);
        $this->assertSame('maintenance', $facility->status);
    }

    public function test_menghapus_fasilitas_juga_membersihkan_pivot(): void
    {
        $program = $this->studyProgram();

        $facility = $this->facility();
        $facility->studyPrograms()->sync([$program->id]);

        $this->actingAs($this->admin())
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect();

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        $this->assertDatabaseMissing('facility_study_program', [
            'facility_id' => $facility->id,
            'study_program_id' => $program->id,
        ]);
    }

    public function test_tamu_tidak_bisa_membuka_halaman_admin_fasilitas(): void
    {
        $this->get(route('admin.facilities.index'))->assertRedirect(route('admin.login'));
    }

    /**
     * Gambar yang diunggah admin harus tersimpan di disk publik DAN muncul
     * di halaman publik.
     *
     * Dua sisi diuji sekaligus karena kegagalannya berbeda dan sama-sama
     * terlihat sebagai "gambar tidak muncul" di browser:
     *
     * 1. Penyimpanan — file harus benar-benar tersimpan di disk `public`,
     *    bukan disk default aplikasi (`FILESYSTEM_DISK=local`), yang tidak
     *    bisa dibaca lewat symlink `/storage`.
     * 2. Perenderan — `imageUrl()` harus mengembalikan URL disk publik, dan
     *    halaman publik harus memuat URL itu di tag `img`.
     */
    public function test_gambar_yang_diunggah_tersimpan_dan_tampil_di_halaman_publik(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Lab Fotografi',
                'category' => 'Laboratorium',
                'status' => 'available',
                'image' => UploadedFile::fake()->image('lab.png', 400, 300),
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Lab Fotografi')->firstOrFail();

        $this->assertNotNull($facility->image, 'Path gambar harus tersimpan di database.');

        // Yang menentukan gambar tampil atau tidak bukan string URL-nya, tapi
        // file-nya benar-benar ada di disk yang bisa diakses lewat symlink
        // `/storage`. Jadi di sini yang diuji adalah lokasinya.
        //
        // URL tidak dipakai sebagai pembeda: `Storage::fake()` membuat disk
        // `public` dan `local` sama-sama mengembalikan URL `/storage/...`,
        // sehingga assert URL tetap hijau walau aplikasi memakai disk yang
        // salah. Lokasi file yang benar-benar memisahkan keduanya.
        Storage::disk('public')->assertExists($facility->image);
        Storage::disk('local')->assertMissing($facility->image);

        $url = $facility->imageUrl();

        $this->assertStringEndsWith('/storage/'.$facility->image, $url);

        $this->get(route('profil.sarana-prasarana'))
            ->assertOk()
            ->assertSee(e($url), false);
    }

    /**
     * Nama wajib — validasi nama kosong harus ditolak sebelum menyentuh
     * database, supaya staf melihat pesan galat, bukan error SQL.
     */
    public function test_fasilitas_tanpa_nama_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'category' => 'Laboratorium',
                'status' => 'available',
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('facilities', 0);
    }

    /* ------------------------------------------------------------------ */
    /* Kategori yang bisa diketik (combobox) */
    /* ------------------------------------------------------------------ */

    /**
     * Kategori boleh diisi nilai baru di luar daftar, lalu langsung jadi
     * pilihan di filter halaman publik.
     *
     * Ini inti dari permintaan "tambah kategori lain": daftar kategori
     * yang tersedia tidak pernah lengkap, jadi membekukan pilihan hanya
     * membuat staf salah pilih agar field terisi.
     */
    public function test_admin_bisa_menulis_kategori_baru_di_luar_daftar(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Studio Musik',
                'category' => 'Studio Musik',
                'status' => 'available',
            ])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHasNoErrors();

        $facility = Facility::query()->where('name', 'Studio Musik')->firstOrFail();

        $this->assertSame('Studio Musik', $facility->category);

        $this->assertContains('Studio Musik', Facility::categoryList());

        $this->get(route('profil.sarana-prasarana'))
            ->assertOk()
            ->assertSee('Studio Musik');
    }

    /**
     * Nilai dari daftar tetap bisa dipilih dan tidak berubah.
     */
    public function test_kategori_dari_daftar_tetap_bisa_dipilih(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Lab Kimia',
                'category' => 'Laboratorium',
                'status' => 'available',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            'Laboratorium',
            Facility::query()->where('name', 'Lab Kimia')->firstOrFail()->category,
        );
    }

    /**
     * Spasi ganda dan spasi di ujung diratakan sebelum disimpan.
     *
     * Tanpa ini "  Perpustakaan   Digital  " dan "Perpustakaan Digital"
     * menjadi dua chip filter terpisah yang isinya sama persis, dan staf
     * mengira filternya rusak.
     */
    public function test_kategori_baru_diratakan_spasinya(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Perpustakaan Digital',
                'category' => '  Perpustakaan   Digital  ',
                'status' => 'available',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            'Perpustakaan Digital',
            Facility::query()->where('name', 'Perpustakaan Digital')->firstOrFail()->category,
        );
    }

    /**
     * Kategori yang hanya berisi spasi dianggap tidak diisi.
     *
     * Kolomnya nullable, tapi field-nya wajib diisi, jadi spasi doang akan
     * ditolak sebagai "wajib diisi" oleh Laravel — ia mem-trim nilai sebelum
     * memeriksa `required`. Yang dijaga test ini adalah supaya tidak ada
     * jalur yangDiam-diam menyimpan spasi menjadi chip filter tersendiri.
     */
    public function test_kategori_hanya_spasi_ditolak_sebagai_kosong(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Ruang Sebelah',
                'category' => '   ',
                'status' => 'available',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('facilities', ['name' => 'Ruang Sebelah']);
        $this->assertNotContains('', Facility::categoryList());
    }

    /**
     * Nilai penanda "tambah kategori lain" harus ditolak, bukan disimpan.
     *
     * Penanda `__tambah__` hanya untuk membuka input teks di browser. Kalau
     * JavaScript tidak berjalan, select itu yang terkirim sendirian dan tidak
     * ada kategori yang bisa dipilih staf. Menolak simpan lebih baik daripada
     * menyimpan fasilitas tanpa kategori: kolomnya nullable, jadi tanpa
     * penolakan fasilitasnya diam-diam hilang dari semua filter kategori di
     * halaman publik tanpa ada yang memberi tahu staf.
     */
    public function test_penanda_tambah_kategori_ditolak_bukan_disimpan(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Ruang Musik',
                'category' => '__tambah__',
                'status' => 'available',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('facilities', ['name' => 'Ruang Musik']);
        $this->assertNotContains('__tambah__', Facility::categoryList());
    }

    /**
     * Kategori wajib diisi.
     */
    public function test_kategori_kosong_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Ruang Tanpa Kategori',
                'status' => 'available',
            ])
            ->assertSessionHasErrors('category');
    }

    /**
     * Terlalu panjang harus ditolak oleh server, bukan dipotong diam-diam.
     */
    public function test_kategori_terlalu_panjang_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.facilities.store'), [
                'name' => 'Ruang Panjang',
                'category' => str_repeat('a', 256),
                'status' => 'available',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('facilities', ['name' => 'Ruang Panjang']);
    }

    /**
     * Form edit kategori kustom harus langsung menampilkan input teksnya,
     * bukan select kosong yang membuat kategori lama tampak hilang.
     */
    public function test_form_edit_menampilkan_kategori_kustom(): void
    {
        $facility = $this->facility(['category' => 'Studio Musik']);

        $response = $this->actingAs($this->admin())
            ->get(route('admin.facilities.edit', $facility));

        $response->assertOk()
            ->assertSee('value="Studio Musik"', escape: false)
            // Mode custom harus aktif sejak render pertama, bukan hanya setelah
            // Alpine berjalan, supaya kategori lama tidak sempat tampil kosong.
            ->assertSee('custom: true', escape: false);
    }

    /**
     * Opsi "Tambah kategori lain" harus benar-benar ada di markup form.
     *
     * Test di atas bisa lolos walau pilihan tambah dihapus dari Blade,
     * karena kategori kustom tetap tampil sebagai teks biasa di halaman.
     * Yang diuji di sini adalahfrastructure select-nya: penanda untuk membuka
     * input teks dan tombol untuk menutupnya lagi.
     */
    public function test_form_menawarkan_opsi_tambah_kategori(): void
    {
        $response = $this->actingAs($this->admin())
            ->get(route('admin.facilities.create'));

        $response->assertOk()
            ->assertSee('value="'.ResourceField::ADD_OPTION_VALUE.'"', escape: false)
            ->assertSee('Tambah kategori lain')
            // Hanya satu elemen yang boleh aktif: select di-disable saat input
            // tampil, dan sebaliknya. Kalau salah satu lupa, kategori terkirim
            // ganda karena keduanya sama-sama memakai name="category".
            ->assertSee('x-bind:disabled="custom"', escape: false)
            ->assertSee('x-bind:disabled="! custom"', escape: false);
    }
}
