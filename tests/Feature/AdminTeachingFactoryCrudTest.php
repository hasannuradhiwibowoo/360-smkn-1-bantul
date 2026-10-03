<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\TeachingFactory;
use App\Models\User;
use Database\Seeders\TeachingFactorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Mitra Teaching Factory: kartu di halaman /profil/teaching-factory yang
 * dibaca dari tabel teaching_factories, plus CRUD adminnya.
 *
 * Yang dijaga tes ini:
 *
 * 1. Halaman admin bisa membuka daftar dan formulir.
 * 2. Mitra bisa ditambah, diubah, dan dihapus.
 * 3. Gambar yang diunggah admin tersimpan di disk publik dan tampil di
 *    halaman publik.
 * 4. Seeder mengisi enam mitra tapi tidak menimpa editan staf saat dijalankan
 *    ulang.
 */
class AdminTeachingFactoryCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'partner_name' => 'PT Contoh Industri',
            'cooperation_type' => 'Kelas industri',
            'year' => 2026,
            'website' => 'https://contoh.test',
            'description' => 'Kerja sama kelas industri dengan program keahlian contoh.',
            'image_alt' => 'Ilustrasi PT Contoh Industri',
            'sort_order' => 1,
            'status' => TeachingFactory::STATUS_ACTIVE,
        ], $overrides);
    }

    /* ------------------------------------------------------------------ */
    /* Admin */
    /* ------------------------------------------------------------------ */

    public function test_halaman_daftar_dan_formulir_terbuka(): void
    {
        $partner = TeachingFactory::factory()->create(['partner_name' => 'PT Mitra Contoh']);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.teaching-factories.index'))->assertOk()->assertSee('PT Mitra Contoh');
        $this->actingAs($admin)->get(route('admin.teaching-factories.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.teaching-factories.edit', $partner->getRouteKey()))
            ->assertOk()
            ->assertSee('PT Mitra Contoh');
    }

    /**
     * Jurusan pengelola dirender sebagai chip yang bisa di-tap, bukan
     * <select multiple> yang menuntut Ctrl/Cmd — pilihan cara itu praktis
     * tidak bisa dipakai di layar sentuh.
     */
    public function test_pilihan_jurusan_dirender_sebagai_chip_yang_sudah_tercentang(): void
    {
        $rpl = StudyProgram::query()->create(['name' => 'Rekayasa Perangkat Lunak', 'short_name' => 'RPL', 'slug' => 'rpl']);
        $tkj = StudyProgram::query()->create(['name' => 'Teknik Komputer dan Jaringan', 'short_name' => 'TKJ', 'slug' => 'tkj']);

        $partner = TeachingFactory::factory()->create(['partner_name' => 'Seven Inc']);
        $partner->studyPrograms()->sync([$rpl->getKey()]);

        $html = $this->actingAs($this->admin())
            ->get(route('admin.teaching-factories.edit', $partner->getRouteKey()))
            ->assertOk()
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Teknik Komputer dan Jaringan')
            ->assertDontSee('name="study_program_ids[]" multiple', false)
            ->getContent();

        // Jurusan yang sudah dikelola harus tercentang; yang lain tidak.
        $this->assertMatchesRegularExpression(
            '/name="study_program_ids\[\]" value="'.$rpl->getKey().'"[^>]*checked/',
            $html,
        );
        $this->assertDoesNotMatchRegularExpression(
            '/name="study_program_ids\[\]" value="'.$tkj->getKey().'"[^>]*checked/',
            $html,
        );
    }

    public function test_mitra_bisa_ditambahkan_lewat_admin(): void
    {
        $program = StudyProgram::query()->create(['name' => 'Rekayasa Perangkat Lunak', 'short_name' => 'RPL', 'slug' => 'rpl']);

        $this->actingAs($this->admin())
            ->post(route('admin.teaching-factories.store'), $this->payload([
                'study_program_ids' => [$program->getKey()],
            ]))
            ->assertRedirect(route('admin.teaching-factories.index'))
            ->assertSessionHas('success');

        $partner = TeachingFactory::query()->where('partner_name', 'PT Contoh Industri')->firstOrFail();

        $this->assertSame([$program->getKey()], $partner->studyPrograms()->pluck('study_programs.id')->all());
        $this->assertSame('Kelas industri', $partner->cooperation_type);
        $this->assertSame(2026, $partner->year);
    }

    /**
     * Mitra tanpa jurusan diperbolehkan selama pengelolanya belum ditentukan.
     */
    public function test_mitra_bisa_dibuat_tanpa_jurusan(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.teaching-factories.store'), $this->payload())
            ->assertRedirect(route('admin.teaching-factories.index'));

        $partner = TeachingFactory::query()->where('partner_name', 'PT Contoh Industri')->firstOrFail();

        $this->assertCount(0, $partner->studyPrograms);
    }

    public function test_mengubah_mitra_menyinkronkan_jurusan_pengelola(): void
    {
        $rpl = StudyProgram::query()->create(['name' => 'Rekayasa Perangkat Lunak', 'short_name' => 'RPL', 'slug' => 'rpl']);
        $tkj = StudyProgram::query()->create(['name' => 'Teknik Komputer dan Jaringan', 'short_name' => 'TKJ', 'slug' => 'tkj']);

        $partner = TeachingFactory::factory()->create(['partner_name' => 'Seven Inc']);
        $partner->studyPrograms()->sync([$rpl->getKey()]);

        $this->actingAs($this->admin())
            ->put(route('admin.teaching-factories.update', $partner->getRouteKey()), $this->payload([
                'partner_name' => 'Seven Inc',
                'study_program_ids' => [$tkj->getKey()],
            ]))
            ->assertRedirect(route('admin.teaching-factories.index'));

        $this->assertSame([$tkj->getKey()], $partner->refresh()->studyPrograms()->pluck('study_programs.id')->all());
    }

    public function test_mitra_bisa_diubah_lewat_admin(): void
    {
        $partner = TeachingFactory::factory()->create(['partner_name' => 'Nama Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.teaching-factories.update', $partner->getRouteKey()), $this->payload(['partner_name' => 'Nama Baru']))
            ->assertRedirect(route('admin.teaching-factories.index'));

        $this->assertSame('Nama Baru', $partner->refresh()->partner_name);
    }

    public function test_mitra_tanpa_nama_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.teaching-factories.store'), $this->payload(['partner_name' => '']))
            ->assertSessionHasErrors('partner_name');

        $this->assertDatabaseCount('teaching_factories', 0);
    }

    public function test_mitra_bisa_dihapus_lewat_admin(): void
    {
        $partner = TeachingFactory::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.teaching-factories.destroy', $partner->getRouteKey()))
            ->assertRedirect();

        $this->assertDatabaseMissing('teaching_factories', ['id' => $partner->getKey()]);
    }

    public function test_menghapus_mitra_membersihkan_pivot_jurusan(): void
    {
        $program = StudyProgram::query()->create(['name' => 'Rekayasa Perangkat Lunak', 'short_name' => 'RPL', 'slug' => 'rpl']);

        $partner = TeachingFactory::factory()->create();
        $partner->studyPrograms()->sync([$program->getKey()]);

        $this->actingAs($this->admin())
            ->delete(route('admin.teaching-factories.destroy', $partner->getRouteKey()))
            ->assertRedirect();

        $this->assertDatabaseMissing('teaching_factories', ['id' => $partner->getKey()]);
        $this->assertDatabaseMissing('study_program_teaching_factory', [
            'teaching_factory_id' => $partner->getKey(),
            'study_program_id' => $program->getKey(),
        ]);
    }

    public function test_admin_mencari_mitra_lewat_jenis_kerja_sama(): void
    {
        TeachingFactory::factory()->create(['partner_name' => 'PT Satu', 'cooperation_type' => 'Kelas industri']);
        TeachingFactory::factory()->create(['partner_name' => 'PT Dua', 'cooperation_type' => 'Guru tamu']);

        $this->actingAs($this->admin())
            ->get(route('admin.teaching-factories.index', ['q' => 'Guru tamu']))
            ->assertOk()
            ->assertSee('PT Dua')
            ->assertDontSee('PT Satu');
    }

    public function test_tamu_tidak_bisa_membuka_halaman_admin_tefa(): void
    {
        $this->get(route('admin.teaching-factories.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.teaching-factories.create'))->assertRedirect(route('admin.login'));
    }

    public function test_sidebar_admin_taut_ke_daftar_tefa(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.teaching-factories.index'), false);
    }

    /* ------------------------------------------------------------------ */
    /* Gambar */
    /* ------------------------------------------------------------------ */

    public function test_gambar_mitra_tersimpan_di_disk_publik_dan_tampil_di_halaman_publik(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->actingAs($this->admin())
            ->post(route('admin.teaching-factories.store'), $this->payload([
                'image' => UploadedFile::fake()->image('tefa.png', 800, 600),
            ]))
            ->assertRedirect(route('admin.teaching-factories.index'));

        $partner = TeachingFactory::query()->where('partner_name', 'PT Contoh Industri')->firstOrFail();

        $this->assertNotNull($partner->image, 'Path gambar harus tersimpan di database.');
        Storage::disk('public')->assertExists($partner->image);
        Storage::disk('local')->assertMissing($partner->image);

        $this->get(route('profil.teaching-factory'))
            ->assertOk()
            ->assertSee(e(Storage::disk('public')->url($partner->image)), false)
            ->assertSee('Ilustrasi PT Contoh Industri');
    }

    public function test_mengganti_gambar_menghapus_gambar_lama(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.teaching-factories.store'), $this->payload([
                'image' => UploadedFile::fake()->image('pertama.png'),
            ]));

        $lama = TeachingFactory::query()->firstOrFail()->image;

        Storage::disk('public')->assertExists($lama);

        $this->actingAs($this->admin())
            ->put(route('admin.teaching-factories.update', TeachingFactory::query()->firstOrFail()), $this->payload([
                'image' => UploadedFile::fake()->image('kedua.png'),
            ]))
            ->assertRedirect(route('admin.teaching-factories.index'));

        $baru = TeachingFactory::query()->firstOrFail()->image;

        $this->assertNotSame($lama, $baru, 'Gambar baru harus punya path sendiri.');
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($baru);
    }

    /* ------------------------------------------------------------------ */
    /* Seeder */
    /* ------------------------------------------------------------------ */

    public function test_seeder_mengisi_enam_mitra(): void
    {
        $this->seed(TeachingFactorySeeder::class);

        $this->assertSame(6, TeachingFactory::query()->count());
    }

    public function test_seeder_ulang_tidak_menimpa_editan_admin(): void
    {
        TeachingFactory::factory()->create([
            'partner_name' => 'Seven Inc',
            'description' => 'Deskripsi hasil editan staf.',
            'sort_order' => 99,
        ]);

        $this->seed(TeachingFactorySeeder::class);

        $partner = TeachingFactory::query()->where('partner_name', 'Seven Inc')->firstOrFail();

        $this->assertSame('Deskripsi hasil editan staf.', $partner->description);
        $this->assertSame(99, $partner->sort_order);
    }
}
