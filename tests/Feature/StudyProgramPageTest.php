<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use Database\Seeders\JoinUsProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyProgramPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(JoinUsProgramSeeder::class);
    }

    public function test_halaman_jurusan_memakai_tampilan_baru_lengkap_dengan_galeri(): void
    {
        $program = StudyProgram::query()
            ->where('slug', 'rekayasa-perangkat-lunak')
            ->firstOrFail();

        $this->get(route('program-keahlian.show', $program->slug))
            ->assertOk()
            ->assertSee('Tentang Jurusan')
            ->assertSee('Materi yang Dipelajari')
            ->assertSee('Prospek Kerja')
            ->assertSee('jurusan/rekayasaperangkatlunak.jpg');
    }

    public function test_semua_jurusan_memakai_tampilan_baru(): void
    {
        foreach (StudyProgram::query()->pluck('slug') as $slug) {
            $this->get(route('program-keahlian.show', $slug))
                ->assertOk()
                ->assertSee('Tentang Jurusan')
                ->assertSee('Materi yang Dipelajari')
                ->assertSee('Prospek Kerja');
        }
    }

    public function test_badge_jurusan_tidak_lagi_ditampilkan(): void
    {
        $program = StudyProgram::query()
            ->where('slug', 'rekayasa-perangkat-lunak')
            ->firstOrFail();

        $this->get(route('program-keahlian.show', $program->slug))
            ->assertOk()
            ->assertDontSee('tracking-wide text-brand-800', escape: false);
    }
}
