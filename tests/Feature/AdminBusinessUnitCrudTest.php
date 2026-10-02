<?php

namespace Tests\Feature;

use App\Models\BusinessUnit;
use App\Models\User;
use Database\Seeders\BusinessUnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Unit BLUD: kartu di halaman /blud yang kini dibaca dari tabel
 * business_units, plus CRUD adminnya.
 *
 * Yang dijaga tes ini:
 *
 * 1. Halaman publik benar-benar membaca tabel, bukan array PHP lagi. Kalau
 *    querynya dikembalikan ke sumber statis, halaman tetap tampil rapi dan
 *    semua tes render tetap lolos — yang gagal hanya pengeditednya, karena
 *    perubahan di admin tidak akan pernah kelihatan di situs.
 * 2. Urutan kartu mengikuti sort_order, karena itulah urutan yang dibaca
 *    admin.
 * 3. Foto yang diunggah admin tersimpan di disk publik, dan replacing foto
 *    tidak meninggalkan berkas yatim di disk.
 */
class AdminBusinessUnitCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    /**
     * @return array<string, string>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'K-Tuba Digital Printing',
            'program' => 'Desain Komunikasi Visual (DKV)',
            'description' => 'Percetakan digital untuk banner, brosur, dan sablon.',
            'image_alt' => 'Mesin cetak K-Tuba',
            'sort_order' => 1,
        ], $overrides);
    }

    /* ------------------------------------------------------------------ */
    /* Halaman publik */
    /* ------------------------------------------------------------------ */

    public function test_halaman_blud_menampilkan_unit_dari_database(): void
    {
        BusinessUnit::factory()->create([
            'name' => 'Skansaba Store',
            'description' => 'Toko ritel dan e-commerce sekolah.',
        ]);

        $this->get(route('blud'))
            ->assertOk()
            ->assertSee('Skansaba Store')
            ->assertSee('Toko ritel dan e-commerce sekolah.');
    }

    public function test_halaman_blud_tidak_menampilkan_unit_lama_yang_sudah_dihapus(): void
    {
        BusinessUnit::factory()->create(['name' => 'Unit Dihapus']);

        BusinessUnit::query()->where('name', 'Unit Dihapus')->delete();

        $this->get(route('blud'))->assertOk()->assertDontSee('Unit Dihapus');
    }

    /**
     * Urutan kartu mengikuti sort_order, bukan urutan id.
     *
     * Admin mengetik angka urut, jadi urutan id tidak boleh ikut menentukan
     * tampilan — baru disimpan dari unit kedua pun kartu pertama akan
     * bergeser.
     */
    public function test_urutan_kartu_mengikuti_sort_order(): void
    {
        BusinessUnit::factory()->create(['name' => 'Unit Kedua', 'sort_order' => 20]);
        BusinessUnit::factory()->create(['name' => 'Unit Pertama', 'sort_order' => 1]);

        $this->assertSame(
            ['Unit Pertama', 'Unit Kedua'],
            BusinessUnit::query()->ordered()->pluck('name')->all(),
        );
    }

    /**
     * Unit tanpa program tidak boleh memunculkan baris "Dikelola oleh".
     *
     *_program_ nullable dipakai unit seperti kafetaria sekolah yang tidak
     * dikelola satu jurusan pun, jadi label kosongnya harus hilang, bukan
     * tampil setengah jadi.
     */
    public function test_unit_tanpa_program_tidak_menampilkan_label_dikelola_oleh(): void
    {
        BusinessUnit::factory()->create([
            'name' => 'Kafetaria Sekolah',
            'program' => null,
        ]);

        $this->get(route('blud'))
            ->assertOk()
            ->assertSee('Kafetaria Sekolah')
            ->assertDontSee('Dikelola oleh');
    }

    /* ------------------------------------------------------------------ */
    /* Admin */
    /* ------------------------------------------------------------------ */

    public function test_unit_blud_bisa_ditambahkan_lewat_admin(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.business-units.store'), $this->payload())
            ->assertRedirect(route('admin.business-units.index'))
            ->assertSessionHas('success');

        $unit = BusinessUnit::query()->where('name', 'K-Tuba Digital Printing')->firstOrFail();

        $this->assertSame('Desain Komunikasi Visual (DKV)', $unit->program);
        $this->assertSame(1, $unit->sort_order);
    }

    public function test_unit_blud_bisa_diubah_lewat_admin(): void
    {
        $unit = BusinessUnit::factory()->create(['name' => 'Nama Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.business-units.update', $unit->getRouteKey()), $this->payload(['name' => 'Nama Baru']))
            ->assertRedirect(route('admin.business-units.index'));

        $unit->refresh();

        $this->assertSame('Nama Baru', $unit->name);
    }

    public function test_unit_blud_tanpa_nama_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.business-units.store'), $this->payload(['name' => '']))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('business_units', 0);
    }

    public function test_menambah_unit_tidak_menghapus_unit_lama(): void
    {
        BusinessUnit::factory()->create(['name' => 'SPOIN']);

        $this->actingAs($this->admin())
            ->post(route('admin.business-units.store'), $this->payload());

        $this->assertSame(2, BusinessUnit::query()->count());
    }

    public function test_admin_mencari_unit_lewat_kolom_program(): void
    {
        BusinessUnit::factory()->create([
            'name' => 'Bank BPD',
            'program' => 'Akuntansi (AKL)',
        ]);
        BusinessUnit::factory()->create([
            'name' => 'SPOIN',
            'program' => 'Manajemen Perkantoran',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.business-units.index', ['q' => 'Akuntansi']))
            ->assertOk()
            ->assertSee('Bank BPD')
            ->assertDontSee('SPOIN');
    }

    /* ------------------------------------------------------------------ */
    /* Foto */
    /* ------------------------------------------------------------------ */

    public function test_gambar_blud_tersimpan_di_disk_publik_dan_tampil_di_halaman_publik(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->actingAs($this->admin())
            ->post(route('admin.business-units.store'), $this->payload([
                'image' => UploadedFile::fake()->image('ktuba.png', 800, 450),
            ]))
            ->assertRedirect(route('admin.business-units.index'));

        $unit = BusinessUnit::query()->where('name', 'K-Tuba Digital Printing')->firstOrFail();

        $this->assertNotNull($unit->image, 'Path gambar harus tersimpan di database.');

        // URL tidak dipakai sebagai pembeda: `Storage::fake()` membuat disk
        // `public` dan `local` sama-sama mengembalikan URL `/storage/...`.
        Storage::disk('public')->assertExists($unit->image);
        Storage::disk('local')->assertMissing($unit->image);

        $this->get(route('blud'))
            ->assertOk()
            ->assertSee(e(Storage::disk('public')->url($unit->image)), false)
            ->assertSee('Mesin cetak K-Tuba');
    }

    /**
     * Unggahan baru harus menghapus berkas lama, bukan menumpuknya.
     *
     * Kalau berkas lama dibiarkan, setiap penggantian foto menambah satu
     * berkas tak terpakai di storage dan tidak ada yang membersihkannya —
     * mengganti foto sekali saja sudah cukup untuk mulai menumpuk.
     */
    public function test_mengganti_foto_menghapus_foto_lama(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.business-units.store'), $this->payload([
                'image' => UploadedFile::fake()->image('pertama.png'),
            ]));

        $lama = BusinessUnit::query()->firstOrFail()->image;

        Storage::disk('public')->assertExists($lama);

        $this->actingAs($this->admin())
            ->put(route('admin.business-units.update', BusinessUnit::query()->firstOrFail()), $this->payload([
                'image' => UploadedFile::fake()->image('kedua.png'),
            ]))
            ->assertRedirect(route('admin.business-units.index'));

        $baru = BusinessUnit::query()->firstOrFail()->image;

        $this->assertNotSame($lama, $baru, 'Foto baru harus punya path sendiri.');
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($baru);
    }

    /**
     * Menghapus unit harus menghapus fotonya juga.
     */
    public function test_menghapus_unit_menghapus_fotonya(): void
    {
        Storage::fake('public');

        $unit = BusinessUnit::factory()->create(['image' => 'blud/contoh.png']);

        Storage::disk('public')->put('blud/contoh.png', 'isi');

        $this->actingAs($this->admin())
            ->delete(route('admin.business-units.destroy', $unit->getRouteKey()))
            ->assertRedirect();

        Storage::disk('public')->assertMissing('blud/contoh.png');
    }

    /* ------------------------------------------------------------------ */
    /* Seeder */
    /* ------------------------------------------------------------------ */

    /**
     * Salinan foto harus mengikuti berkas terbaru di public/.
     *
     * storage/app/public diabaikan git, jadi folder itu tidak pernah ikut
     * berubah saat repo diperbarui. Kalau seeder memakai nama tetap dan
     * asal skip kalau berkasnya sudah ada, kompresi foto di main — atau
     * penggantian foto ini lagi nanti — tidak akan pernah sampai ke server
     * yang storage-nya sudah terisi. Situsnya tetap jalan, fotonya cuma
     * diam-diam tetap versi lama selamanya.
     */
    public function test_seeder_menyegarkan_salinan_foto_yang_basi(): void
    {
        Storage::fake('public');

        $path = 'blud/foto-ktuba.jpeg';

        // Salinan lama: isi dummy dengan panjang berbeda dari aslinya,
        // persis keadaan setelah foto ditekan ulang di repository.
        Storage::disk('public')->put($path, 'isi lama');

        $this->seed(BusinessUnitSeeder::class);

        Storage::disk('public')->assertExists($path);

        $this->assertSame(
            (int) filesize(public_path('foto-blud/foto-ktuba.jpeg')),
            Storage::disk('public')->size($path),
            'Salinan foto harus disegarkan dari berkas terbaru di public/.',
        );
    }

    /**
     * Menjalankan `db:seed` ulang tidak boleh membuang editan staf.
     *
     * Berbeda dengan FacilitySeeder yang isinya data contoh, data BLUD ini
     * asli dan akan disunting admin — jadi seeder hanya boleh mengisi baris
     * yang belum ada.
     */
    public function test_seeder_ulang_tidak_menimpa_editan_admin(): void
    {
        BusinessUnit::factory()->create([
            'name' => 'SPOIN',
            'description' => 'Deskripsi hasil editan staf.',
            'sort_order' => 99,
        ]);

        $this->seed(BusinessUnitSeeder::class);

        $unit = BusinessUnit::query()->where('name', 'SPOIN')->firstOrFail();

        $this->assertSame('Deskripsi hasil editan staf.', $unit->description);
        $this->assertSame(99, $unit->sort_order);
    }

    public function test_seeder_mengisi_semua_unit_blud_yang_hilang(): void
    {
        $this->seed(BusinessUnitSeeder::class);

        $this->assertSame(9, BusinessUnit::query()->count());

        // Kafetaria sengaja tanpa program, jadi baris "Dikelola oleh"
        // tidak muncul di kartu.
        $this->assertNull(
            BusinessUnit::query()->where('name', 'Cafetaria / Kantin Sekolah')->firstOrFail()->program,
        );
    }

    /* ------------------------------------------------------------------ */
    /* Akses */
    /* ------------------------------------------------------------------ */

    public function test_tamu_tidak_bisa_membuka_halaman_admin_blud(): void
    {
        $this->get(route('admin.business-units.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.business-units.create'))->assertRedirect(route('admin.login'));
    }

    /**
     * Menu BLUD harus muncul di sidebar dan mengarah ke halaman yang benar.
     *
     * Rute yang benar tapi tidak tertaut di sidebar tidak akan pernah dipakai
     * staf, jadi ini harus gagal begitu linkage-nya hilang.
     */
    public function test_sidebar_admin_taut_ke_daftar_unit_blud(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.business-units.index'), false);
    }
}
