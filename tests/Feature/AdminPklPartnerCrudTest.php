<?php

namespace Tests\Feature;

use App\Models\PklPartner;
use App\Models\User;
use Database\Seeders\PklPartnerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Dudi PKL: kartu di halaman /informasi/pkl yang dibaca dari tabel
 * pkl_partners, plus CRUD adminnya.
 *
 * Yang dijaga tes ini:
 *
 * 1. Halaman publik benar-benar membaca tabel, bukan array PHP lagi.
 * 2. Urutan kartu mengikuti sort_order.
 * 3. Gambar yang diunggah admin tersimpan di disk publik, dan menggantinya
 *    tidak meninggalkan berkas yatim.
 * 4. Seeder mengisi 24 dudi tapi tidak menimpa editan staf saat dijalankan ulang.
 */
class AdminPklPartnerCrudTest extends TestCase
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
            'name' => 'PT Contoh Digital',
            'category' => 'PT',
            'address' => 'Jl. Contoh No.1, Yogyakarta',
            'leader' => 'Budi Santoso',
            'website' => 'https://contoh.test',
            'description' => 'Perusahaan pengembang perangkat lunak asal Yogyakarta.',
            'image_alt' => 'Ilustrasi PT Contoh Digital',
            'sort_order' => 1,
        ], $overrides);
    }

    /* ------------------------------------------------------------------ */
    /* Admin */
    /* ------------------------------------------------------------------ */

    public function test_dudi_bisa_ditambahkan_lewat_admin(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.pkl-partners.store'), $this->payload())
            ->assertRedirect(route('admin.pkl-partners.index'))
            ->assertSessionHas('success');

        $partner = PklPartner::query()->where('name', 'PT Contoh Digital')->firstOrFail();

        $this->assertSame('PT', $partner->category);
        $this->assertSame('Budi Santoso', $partner->leader);
        $this->assertSame(1, $partner->sort_order);
    }

    public function test_dudi_bisa_diubah_lewat_admin(): void
    {
        $partner = PklPartner::factory()->create(['name' => 'Nama Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.pkl-partners.update', $partner->getRouteKey()), $this->payload(['name' => 'Nama Baru']))
            ->assertRedirect(route('admin.pkl-partners.index'));

        $this->assertSame('Nama Baru', $partner->refresh()->name);
    }

    public function test_dudi_tanpa_nama_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.pkl-partners.store'), $this->payload(['name' => '']))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('pkl_partners', 0);
    }

    public function test_dudi_bisa_dihapus_lewat_admin(): void
    {
        $partner = PklPartner::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.pkl-partners.destroy', $partner->getRouteKey()))
            ->assertRedirect();

        $this->assertDatabaseMissing('pkl_partners', ['id' => $partner->getKey()]);
    }

    public function test_admin_mencari_dudi_lewat_kategori(): void
    {
        PklPartner::factory()->create(['name' => 'PT Satu', 'category' => 'PT']);
        PklPartner::factory()->create(['name' => 'Dinas Dua', 'category' => 'Instansi Pemerintah']);

        $this->actingAs($this->admin())
            ->get(route('admin.pkl-partners.index', ['q' => 'Instansi Pemerintah']))
            ->assertOk()
            ->assertSee('Dinas Dua')
            ->assertDontSee('PT Satu');
    }

    public function test_tamu_tidak_bisa_membuka_halaman_admin_pkl(): void
    {
        $this->get(route('admin.pkl-partners.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.pkl-partners.create'))->assertRedirect(route('admin.login'));
    }

    public function test_sidebar_admin_taut_ke_daftar_dudi_pkl(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.pkl-partners.index'), false);
    }

    /* ------------------------------------------------------------------ */
    /* Gambar */
    /* ------------------------------------------------------------------ */

    public function test_gambar_dudi_tersimpan_di_disk_publik_dan_tampil_di_halaman_publik(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->actingAs($this->admin())
            ->post(route('admin.pkl-partners.store'), $this->payload([
                'image' => UploadedFile::fake()->image('dudi.png', 800, 600),
            ]))
            ->assertRedirect(route('admin.pkl-partners.index'));

        $partner = PklPartner::query()->where('name', 'PT Contoh Digital')->firstOrFail();

        $this->assertNotNull($partner->image, 'Path gambar harus tersimpan di database.');
        Storage::disk('public')->assertExists($partner->image);
        Storage::disk('local')->assertMissing($partner->image);

        $this->get(route('informasi.pkl'))
            ->assertOk()
            ->assertSee(e(Storage::disk('public')->url($partner->image)), false)
            ->assertSee('Ilustrasi PT Contoh Digital');
    }

    public function test_mengganti_gambar_menghapus_gambar_lama(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.pkl-partners.store'), $this->payload([
                'image' => UploadedFile::fake()->image('pertama.png'),
            ]));

        $lama = PklPartner::query()->firstOrFail()->image;

        Storage::disk('public')->assertExists($lama);

        $this->actingAs($this->admin())
            ->put(route('admin.pkl-partners.update', PklPartner::query()->firstOrFail()), $this->payload([
                'image' => UploadedFile::fake()->image('kedua.png'),
            ]))
            ->assertRedirect(route('admin.pkl-partners.index'));

        $baru = PklPartner::query()->firstOrFail()->image;

        $this->assertNotSame($lama, $baru, 'Gambar baru harus punya path sendiri.');
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($baru);
    }

    /* ------------------------------------------------------------------ */
    /* Seeder */
    /* ------------------------------------------------------------------ */

    public function test_seeder_mengisi_dua_puluh_empat_dudi(): void
    {
        Storage::fake('public');

        $this->seed(PklPartnerSeeder::class);

        $this->assertSame(24, PklPartner::query()->count());

        $first = PklPartner::query()->ordered()->firstOrFail();

        $this->assertSame('PT Diginet Media', $first->name);
        $this->assertNotNull($first->image);
    }

    public function test_seeder_ulang_tidak_menimpa_editan_admin(): void
    {
        Storage::fake('public');

        PklPartner::factory()->create([
            'name' => 'PT Diginet Media',
            'description' => 'Deskripsi hasil editan staf.',
            'sort_order' => 99,
        ]);

        $this->seed(PklPartnerSeeder::class);

        $partner = PklPartner::query()->where('name', 'PT Diginet Media')->firstOrFail();

        $this->assertSame('Deskripsi hasil editan staf.', $partner->description);
        $this->assertSame(99, $partner->sort_order);
    }
}
