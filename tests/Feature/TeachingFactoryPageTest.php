<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\TeachingFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Halaman publik /profil/teaching-factory.
 *
 * Yang dijaga tes ini:
 *
 * 1. Halaman benar-benar membaca tabel teaching_factories, bukan data statis.
 * 2. Mitra nonaktif tidak pernah tampil.
 * 3. Setiap kartu menampilkan label singkat jurusan pengelolanya.
 * 4. Pencarian dan filter jurusan menyaring kartu.
 */
class TeachingFactoryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_teaching_factory_terbuka(): void
    {
        $this->get(route('profil.teaching-factory'))->assertOk();
    }

    public function test_mitra_aktif_tampil_dan_nonaktif_disembunyikan(): void
    {
        TeachingFactory::factory()->create(['partner_name' => 'PT Mitra Aktif']);
        TeachingFactory::factory()->inactive()->create(['partner_name' => 'PT Mitra Nonaktif']);

        $this->get(route('profil.teaching-factory'))
            ->assertOk()
            ->assertSee('PT Mitra Aktif')
            ->assertDontSee('PT Mitra Nonaktif');
    }

    public function test_mitra_menampilkan_label_singkat_jurusan_pengelola(): void
    {
        $rpl = StudyProgram::query()->create([
            'name' => 'Rekayasa Perangkat Lunak',
            'short_name' => 'RPL',
            'slug' => 'rpl',
        ]);
        $tkj = StudyProgram::query()->create([
            'name' => 'Teknik Komputer dan Jaringan',
            'short_name' => 'TKJ',
            'slug' => 'tkj',
        ]);

        $partner = TeachingFactory::factory()->create(['partner_name' => 'Seven Inc']);
        $partner->studyPrograms()->sync([$rpl->getKey(), $tkj->getKey()]);

        $this->get(route('profil.teaching-factory'))
            ->assertOk()
            ->assertSee('Seven Inc')
            ->assertSee('RPL')
            ->assertSee('TKJ');
    }

    public function test_pencarian_menyaring_mitra(): void
    {
        TeachingFactory::factory()->create(['partner_name' => 'Telkom Indonesia']);
        TeachingFactory::factory()->create(['partner_name' => 'Bank Bantul']);

        $this->get(route('profil.teaching-factory', ['search' => 'Telkom']))
            ->assertOk()
            ->assertSee('Telkom Indonesia')
            ->assertDontSee('Bank Bantul');
    }

    public function test_filter_jurusan_menyaring_mitra(): void
    {
        $rpl = StudyProgram::query()->create(['name' => 'Rekayasa Perangkat Lunak', 'short_name' => 'RPL', 'slug' => 'rpl']);
        $tkj = StudyProgram::query()->create(['name' => 'Teknik Komputer dan Jaringan', 'short_name' => 'TKJ', 'slug' => 'tkj']);

        TeachingFactory::factory()->create(['partner_name' => 'Seven Inc'])->studyPrograms()->sync([$rpl->getKey()]);
        TeachingFactory::factory()->create(['partner_name' => 'Telkom Indonesia'])->studyPrograms()->sync([$tkj->getKey()]);

        $this->get(route('profil.teaching-factory', ['program' => $rpl->getKey()]))
            ->assertOk()
            ->assertSee('Seven Inc')
            ->assertDontSee('Telkom Indonesia');
    }

    public function test_keadaan_kosong_ditampilkan_bila_tidak_ada_mitra(): void
    {
        $this->get(route('profil.teaching-factory'))
            ->assertOk()
            ->assertSee('Data Teaching Factory belum tersedia.');
    }
}
