<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\StudyProgram;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class JoinUsModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_dapat_dibuat_dengan_kategori_default(): void
    {
        $teacher = Teacher::create(['name' => 'Budi Santoso']);

        $this->assertSame(Teacher::CATEGORY_KEJURUAN, $teacher->category);
        $this->assertTrue($teacher->is_active);
    }

    public function test_inisial_guru_mengabaikan_gelar(): void
    {
        $teacher = Teacher::create(['name' => 'Drs. Budi Santoso, M.Pd.']);

        $this->assertSame('BS', $teacher->initials);
    }

    public function test_inisial_guru_selalu_terisi_meski_nama_satu_kata(): void
    {
        $this->assertSame('BU', Teacher::create(['name' => 'Budi'])->initials);
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function kasusInisial(): array
    {
        return [
            'gelar depan dua kata' => ['Drs. Suparman, M.Pd.', 'SU'],
            'tanpa gelar depan' => ['Sri Rahayu, S.Pd.', 'SR'],
            'gelar panjang' => ['Hendra Kurniawan, S.Pd., M.Hum.', 'HK'],
            'gelar H.' => ['H. Muhammad Arifin, S.Ag., M.Pd.I.', 'MA'],
            'nama satu kata bergelar' => ['Drs. Budi, M.Pd.', 'BU'],
        ];
    }

    #[DataProvider('kasusInisial')]
    public function test_inisial_guru_mengabaikan_berbagai_gelar(string $name, string $expected): void
    {
        $this->assertSame($expected, Teacher::create(['name' => $name])->initials);
    }

    public function test_guru_punya_relasi_ke_subject_dan_program(): void
    {
        $program = StudyProgram::create(['name' => 'Rekayasa Perangkat Lunak', 'is_active' => true]);
        $subject = Subject::create(['name' => 'Pemrograman']);

        $teacher = Teacher::create([
            'name' => 'Siti Aminah',
            'study_program_id' => $program->id,
            'subject_id' => $subject->id,
        ]);

        $this->assertSame('Rekayasa Perangkat Lunak', $teacher->studyProgram->name);
        $this->assertSame('Pemrograman', $teacher->subject->name);
    }

    public function test_scope_normada_dan_ordered(): void
    {
        Teacher::create(['name' => 'Kejuruan A', 'category' => Teacher::CATEGORY_KEJURUAN]);
        Teacher::create(['name' => 'Normada B', 'category' => Teacher::CATEGORY_NORMADA, 'sort_order' => 1]);
        Teacher::create(['name' => 'Normada C', 'category' => Teacher::CATEGORY_NORMADA, 'sort_order' => 2]);

        $this->assertCount(2, Teacher::query()->normada()->get());
        $this->assertSame('Normada B', Teacher::query()->normada()->ordered()->first()->name);
    }

    public function test_scope_active_menyaring_guru_nonaktif(): void
    {
        Teacher::create(['name' => 'Aktif', 'is_active' => true]);
        Teacher::create(['name' => 'Nonaktif', 'is_active' => false]);

        $this->assertCount(1, Teacher::query()->active()->get());
    }

    public function test_label_kategori_guru(): void
    {
        $this->assertSame('Normada', (new Teacher(['category' => Teacher::CATEGORY_NORMADA]))->category_label);
        $this->assertSame('Tata Usaha', (new Teacher(['category' => Teacher::CATEGORY_TATA_USAHA]))->category_label);
    }

    public function test_organisasi_membuat_slug_otomatis(): void
    {
        $organization = Organization::create(['name' => 'IT & Cyber Club']);

        $this->assertSame('it-cyber-club', $organization->slug);
        $this->assertSame(Organization::STATUS_ACTIVE, $organization->status);
    }

    public function test_slug_organisasi_unik_saat_nama_sama(): void
    {
        $first = Organization::create(['name' => 'Pramuka']);
        $second = Organization::create(['name' => 'Pramuka']);

        $this->assertSame('pramuka', $first->slug);
        $this->assertSame('pramuka-2', $second->slug);
    }

    public function test_label_organisasi_memakai_singkatan(): void
    {
        $organization = Organization::create(['name' => 'Palang Merah Remaja', 'abbreviation' => 'PMR']);

        $this->assertSame('PMR', $organization->label);
    }

    public function test_slug_organisasi_tidak_menimpa_saat_diisi_manual(): void
    {
        $organization = Organization::create(['name' => 'Paskibra', 'slug' => 'paskibra-keren']);

        $this->assertSame('paskibra-keren', $organization->slug);
    }

    public function test_organisasi_tanpa_logo_memakai_placeholder(): void
    {
        $organization = Organization::create(['name' => 'Rohis']);

        $this->assertFalse($organization->hasImage('logo'));
        $this->assertStringContainsString('placeholder', $organization->logoUrl());
    }

    public function test_subject_membuat_slug_dan_punya_relasi_guru(): void
    {
        $subject = Subject::create(['name' => 'Matematika']);
        Teacher::create(['name' => 'Guru MTK', 'subject_id' => $subject->id]);

        $this->assertSame('matematika', $subject->slug);
        $this->assertCount(1, $subject->teachers);
    }

    public function test_guru_tanpa_foto_tidak_punya_foto(): void
    {
        $this->assertFalse(Teacher::create(['name' => 'Tanpa Foto'])->hasPhoto());
        $this->assertTrue(Teacher::create(['name' => 'Ada Foto', 'photo' => 'teachers/a.jpg'])->hasPhoto());
    }
}
