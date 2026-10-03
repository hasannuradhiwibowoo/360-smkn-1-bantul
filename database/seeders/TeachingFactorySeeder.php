<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Models\TeachingFactory;
use Illuminate\Database\Seeder;

/**
 * Mitra Teaching Factory per program keahlian.
 *
 * Datanya berasal dari catatan halaman /teaching-factory SMKN 1 Bantul:
 * satu mitra pendamping untuk tiap program keahlian. Deskripsi dan jenis
 * kerja sama sengaja ringkas karena staf melengkapinya lewat admin.
 *
 * Seeder ini idempoten: baris dicocokkan berdasarkan nama mitra, jadi
 * menjalankannya ulang tidak menimpa editan staf.
 */
class TeachingFactorySeeder extends Seeder
{
    public function run(): void
    {
        $programIds = StudyProgram::query()->pluck('id', 'name');

        foreach ($this->partners() as $index => $partner) {
            $programId = $programIds[$partner['program']] ?? null;

            $record = TeachingFactory::query()->firstOrCreate(
                ['partner_name' => $partner['partner_name']],
                [
                    'cooperation_type' => $partner['cooperation_type'],
                    'year' => 2026,
                    'description' => $partner['description'],
                    'website' => $partner['website'],
                    'sort_order' => $index + 1,
                ],
            );

            // Hanya ditempel saat barisnya benar-benar baru. Kalau staf sudah
            // menyunting jurusan pengelolanya lewat admin, menjalankan seeder
            // ulang tidak boleh mengembalikannya ke pemetaan awal.
            if ($record->wasRecentlyCreated && $programId) {
                $record->studyPrograms()->sync([$programId]);
            }
        }
    }

    /**
     * @return list<array{program: string, partner_name: string, cooperation_type: string, website: string|null, description: string}>
     */
    private function partners(): array
    {
        return [
            [
                'program' => 'Rekayasa Perangkat Lunak',
                'partner_name' => 'Seven Inc',
                'cooperation_type' => 'Kelas industri',
                'website' => null,
                'description' => 'Kerja sama kelas industri dengan program keahlian Rekayasa Perangkat Lunak.',
            ],
            [
                'program' => 'Akuntansi',
                'partner_name' => 'Bank Bantul',
                'cooperation_type' => 'Praktik kerja lapangan',
                'website' => null,
                'description' => 'Kerja sama praktik kerja lapangan dengan program keahlian Akuntansi.',
            ],
            [
                'program' => 'Teknik Komputer dan Jaringan',
                'partner_name' => 'Telkom Indonesia',
                'cooperation_type' => 'Kelas industri',
                'website' => 'https://www.telkom.co.id',
                'description' => 'Kerja sama kelas industri dengan program keahlian Teknik Komputer dan Jaringan.',
            ],
            [
                'program' => 'Desain Komunikasi Visual',
                'partner_name' => 'TE',
                'cooperation_type' => 'Kelas industri',
                'website' => null,
                'description' => 'Kerja sama kelas industri dengan program keahlian Desain Komunikasi Visual.',
            ],
            [
                'program' => 'Manajemen Perkantoran',
                'partner_name' => 'Kantor Pos',
                'cooperation_type' => 'Praktik kerja lapangan',
                'website' => null,
                'description' => 'Kerja sama praktik kerja lapangan dengan program keahlian Manajemen Perkantoran.',
            ],
            [
                'program' => 'Bisnis Digital',
                'partner_name' => 'Abdina Spunbond',
                'cooperation_type' => 'Proyek bersama',
                'website' => null,
                'description' => 'Kerja sama proyek bersama dengan program keahlian Bisnis Digital.',
            ],
        ];
    }
}
