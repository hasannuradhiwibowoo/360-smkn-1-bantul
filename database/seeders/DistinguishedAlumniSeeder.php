<?php

namespace Database\Seeders;

use App\Models\DistinguishedAlumni;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeder data contoh Lulusan Terbaik.
 *
 * SEMUA DATA DI BAWAH ADALAH CONTOH/PLASEHOLDER, BUKAN DATA ALUMNI SEBENARNYA.
 * Nama, perusahaan, dan pencapaian bersifat fiktif untuk keperluan development.
 */
class DistinguishedAlumniSeeder extends Seeder
{
    public function run(): void
    {
        $programs = StudyProgram::query()->pluck('id', 'short_name');

        $data = [
            [
                'name' => 'Budi Santoso',
                'graduation_year' => 2022,
                'program' => 'RPL',
                'major' => 'Rekayasa Perangkat Lunak',
                'current_position' => 'Software Engineer',
                'current_company' => 'Contoh Tech Corp',
                'short_description' => 'Contoh profil alumni yang berkarier di bidang rekayasa perangkat lunak setelah menyelesaikan pendidikan di SMK Negeri 1 Bantul.',
                'achievements' => [
                    [
                        'title' => 'Juara 1 Cyber Security Challenge',
                        'category' => 'Prestasi',
                        'organization' => 'Contoh Penyelenggara',
                        'level' => 'Nasional',
                        'year' => '2024',
                        'description' => 'Contoh pencapaian juara 1 pada kompetisi keamanan siber tingkat nasional yang diselenggarakan oleh lembaga terkait.',
                    ],
                    [
                        'title' => 'Software Engineer di Contoh Tech Corp',
                        'category' => 'Karier',
                        'organization' => 'Contoh Tech Corp',
                        'period' => '2025 - Sekarang',
                        'description' => 'Contoh data: bergabung sebagai software engineer dan terlibat dalam pengembangan produk teknologi perusahaan.',
                    ],
                    [
                        'title' => 'Juara LKS bidang pemrograman',
                        'category' => 'Kompetisi',
                        'organization' => 'Penyelenggara LKS',
                        'level' => 'Nasional',
                        'year' => '2023',
                        'description' => 'Contoh pencapaian juara pada kompetisi LKS bidang pemrograman tingkat nasional.',
                    ],
                ],
            ],
            [
                'name' => 'Siti Rahma',
                'graduation_year' => 2021,
                'program' => 'TKJ',
                'major' => 'Teknik Komputer dan Jaringan',
                'current_position' => 'Network Engineer',
                'current_company' => 'Contoh Network Solutions',
                'short_description' => 'Contoh profil alumni yang berkarier di bidang jaringan komputer dan keamanan jaringan.',
                'achievements' => [
                    [
                        'title' => 'Juara 1 LKS Cyber Security',
                        'category' => 'Prestasi',
                        'organization' => 'Penyelenggara LKS',
                        'level' => 'Nasional',
                        'year' => '2021',
                        'description' => 'Contoh pencapaian juara 1 LKS Cyber Security tingkat nasional.',
                    ],
                    [
                        'title' => 'Sertifikasi profesional jaringan',
                        'category' => 'Teknologi',
                        'organization' => 'Lembaga Sertifikasi',
                        'year' => '2023',
                        'description' => 'Contoh pencapaian memperoleh sertifikasi profesional di bidang jaringan komputer.',
                    ],
                ],
            ],
            [
                'name' => 'Ahmad Fauzan',
                'graduation_year' => 2020,
                'program' => 'DKV',
                'major' => 'Desain Komunikasi Visual',
                'current_position' => 'Founder',
                'current_company' => 'Contoh Creative Studio',
                'short_description' => 'Contoh profil alumni yang membangun usaha kreatif di bidang desain komunikasi visual.',
                'achievements' => [
                    [
                        'title' => 'Mendirikan Contoh Creative Studio',
                        'category' => 'Wirausaha',
                        'organization' => 'Contoh Creative Studio',
                        'period' => '2022 - Sekarang',
                        'description' => 'Contoh data: mendirikan studio kreatif yang melayani klien dari berbagai sektor.',
                    ],
                    [
                        'title' => 'Penghargaan desain tingkat provinsi',
                        'category' => 'Prestasi',
                        'organization' => 'Dinas terkait',
                        'level' => 'Provinsi',
                        'year' => '2023',
                        'description' => 'Contoh pencapaian menerima penghargaan di bidang desain tingkat provinsi.',
                    ],
                    [
                        'title' => 'Mentoring siswa PKL',
                        'category' => 'Kontribusi',
                        'organization' => 'SMK Negeri 1 Bantul',
                        'year' => '2024',
                        'description' => 'Contoh kontribusi: aktif menjadi mentor bagi siswa yang melaksanakan praktik kerja lapangan.',
                    ],
                ],
            ],
            [
                'name' => 'Dewi Lestari',
                'graduation_year' => 2019,
                'program' => 'AKL',
                'major' => 'Akuntansi dan Keuangan Lembaga',
                'current_position' => 'Financial Analyst',
                'current_company' => 'Contoh Bank Syariah',
                'short_description' => 'Contoh profil alumni yang berkarier di bidang akuntansi dan keuangan lembaga.',
                'achievements' => [
                    [
                        'title' => 'Financial Analyst di Contoh Bank Syariah',
                        'category' => 'Karier',
                        'organization' => 'Contoh Bank Syariah',
                        'period' => '2023 - Sekarang',
                        'description' => 'Contoh data: berkarier sebagai financial analyst pada perbankan syariah.',
                    ],
                    [
                        'title' => 'Sarjana Ekonomi dengan predikat cum laude',
                        'category' => 'Akademik',
                        'organization' => 'Contoh Universitas',
                        'year' => '2024',
                        'description' => 'Contoh pencapaian akademik: menyelesaikan pendidikan sarjana dengan predikat cum laude.',
                    ],
                ],
            ],
        ];

        foreach ($data as $index => $item) {
            $program = $item['program'];
            $achievements = $item['achievements'];
            unset($item['achievements'], $item['program']);

            $alumni = DistinguishedAlumni::query()->updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    ...$item,
                    'study_program_id' => $programs[$program] ?? null,
                    'sort_order' => $index + 1,
                    'status' => 'published',
                ],
            );

            $alumni->achievements()->delete();

            foreach ($achievements as $order => $achievement) {
                $alumni->achievements()->create([
                    ...$achievement,
                    'sort_order' => $order + 1,
                ]);
            }
        }
    }
}
