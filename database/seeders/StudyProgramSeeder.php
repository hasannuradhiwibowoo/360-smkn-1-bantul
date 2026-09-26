<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['name' => 'Akuntansi', 'short_name' => 'AKL', 'accent_color' => '#0d9488', 'icon' => 'calculator', 'sort_order' => 1],
            ['name' => 'Layanan Perbankan Syariah', 'short_name' => 'LPS', 'accent_color' => '#7c3aed', 'icon' => 'bank', 'sort_order' => 2],
            ['name' => 'Manajemen Perkantoran', 'short_name' => 'MP', 'accent_color' => '#2563eb', 'icon' => 'briefcase', 'sort_order' => 3],
            ['name' => 'Bisnis Digital', 'short_name' => 'BD', 'accent_color' => '#ea580c', 'icon' => 'shopping-bag', 'sort_order' => 4],
            ['name' => 'Bisnis Ritel', 'short_name' => 'BR', 'accent_color' => '#ca8a04', 'icon' => 'shopping-bag', 'sort_order' => 5],
            ['name' => 'Rekayasa Perangkat Lunak', 'short_name' => 'RPL', 'accent_color' => '#059669', 'icon' => 'code', 'sort_order' => 6],
            ['name' => 'Teknik Komputer dan Jaringan', 'short_name' => 'TKJ', 'accent_color' => '#0891b2', 'icon' => 'server', 'sort_order' => 7],
            ['name' => 'Desain Komunikasi Visual', 'short_name' => 'DKV', 'accent_color' => '#db2777', 'icon' => 'palette', 'sort_order' => 8],
        ];

        $slugs = array_map(fn (array $program): string => Str::slug($program['name']), $programs);

        StudyProgram::query()->whereNotIn('slug', $slugs)->delete();

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => Str::slug($program['name'])],
                $program + [
                    'description' => null,
                    'what_is_learned' => null,
                    'competencies' => null,
                    'career_prospects' => null,
                    'is_active' => true,
                ],
            );
        }
    }
}
