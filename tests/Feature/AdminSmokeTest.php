<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\BusinessUnit;
use App\Models\Download;
use App\Models\News;
use App\Models\Organization;
use App\Models\StudyProgram;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Menyapu seluruh halaman admin yang bisa dibuka.
 *
 * Tujuannya menangkap halaman yang gagal dirender — misalnya field formulir
 * yang menunjuk kolom yang tidak ada, relasi yang salah nama, atau opsi
 * select yang memanggil query keliru. Halaman yang lolos di sini belum tentu
 * benar isinya, tapi halaman yang gagal pasti bug.
 */
class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    /**
     * @return array<string, array{0: string, 1: array<int, string>}>
     */
    public static function pages(): array
    {
        return [
            'dashboard' => ['admin.dashboard', []],
            'achievements.index' => ['admin.achievements.index', []],
            'achievements.create' => ['admin.achievements.create', []],
            'business-units.index' => ['admin.business-units.index', []],
            'business-units.create' => ['admin.business-units.create', []],
            'downloads.index' => ['admin.downloads.index', []],
            'downloads.create' => ['admin.downloads.create', []],
            'news.index' => ['admin.news.index', []],
            'news.create' => ['admin.news.create', []],
            'organizations.index' => ['admin.organizations.index', []],
            'organizations.create' => ['admin.organizations.create', []],
            'study-programs.index' => ['admin.study-programs.index', []],
            'study-programs.create' => ['admin.study-programs.create', []],
            'subjects.index' => ['admin.subjects.index', []],
            'subjects.create' => ['admin.subjects.create', []],
            'teachers.index' => ['admin.teachers.index', []],
            'teachers.create' => ['admin.teachers.create', []],
            'join-us.edit' => ['admin.join-us.edit', ['konten']],
        ];
    }

    #[DataProvider('pages')]
    public function test_halaman_admin_terbuka(string $route, array $params): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get(route($route, $params))
            ->assertOk();
    }

    /**
     * @return array<string, array{0: string, 1: class-string<Model>}>
     */
    public static function editPages(): array
    {
        return [
            'achievements.edit' => ['admin.achievements.edit', Achievement::class],
            'business-units.edit' => ['admin.business-units.edit', BusinessUnit::class],
            'downloads.edit' => ['admin.downloads.edit', Download::class],
            'news.edit' => ['admin.news.edit', News::class],
            'organizations.edit' => ['admin.organizations.edit', Organization::class],
            'study-programs.edit' => ['admin.study-programs.edit', StudyProgram::class],
            'subjects.edit' => ['admin.subjects.edit', Subject::class],
            'teachers.edit' => ['admin.teachers.edit', Teacher::class],
        ];
    }

    #[DataProvider('editPages')]
    public function test_halaman_edit_admin_terbuka(string $route, string $model): void
    {
        $this->seed();

        // Sebagian tabel tidak punya data awal (mis. downloads kosong),
        // jadi record dibuat sendiri supaya formulir edit benar-benar dirender
        // dan bukan sekadar dilewati.
        $record = $model::query()->first() ?? $this->makeRecord($model);

        $this->actingAs($this->admin())
            ->get(route($route, $record))
            ->assertOk();
    }

    /**
     * Record minimal untuk tabel yang kosong setelah seeding.
     *
     * @param  class-string<Model>  $model
     */
    private function makeRecord(string $model): Model
    {
        $attributes = match ($model) {
            BusinessUnit::class => ['name' => 'Unit BLUD Contoh'],
            Download::class => ['title' => 'Formulir Pendaftaran'],
            Achievement::class => ['student_name' => 'Siswa Contoh', 'competition_name' => 'Lomba Contoh'],
            News::class => ['title' => 'Berita Contoh'],
            Organization::class => ['name' => 'Organisasi Contoh', 'slug' => 'organisasi-contoh'],
            StudyProgram::class => ['name' => 'Jurusan Contoh', 'short_name' => 'JC'],
            Subject::class => ['name' => 'Mapel Contoh'],
            Teacher::class => ['name' => 'Guru Contoh, S.Pd.'],
            default => [],
        };

        return $model::query()->create($attributes);
    }
}
