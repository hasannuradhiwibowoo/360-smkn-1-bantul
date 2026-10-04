<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\JoinUsSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Mengisi data halaman Join Us:
 * benefit, 7 organisasi siswa, dan guru normada.
 *
 * Data jurusan dan guru kejuruan di-seed oleh JoinUsProgramSeeder, bukan di
 * sini, karena keduanya terikat pada baris study_programs yang sudah ada.
 */
class JoinUsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedBenefits();
        $this->seedAlur();
        $this->seedFaq();
        $this->seedOrganizations();
        $this->seedNormadaTeachers();
    }

    /**
     * Enam kartu keunggulan.
     *
     * Sumbernya config('school.join_us_benefit_items'), bukan daftar lokal,
     * supaya teks awal di database sama persis dengan tampilan halaman publik.
     */
    private function seedBenefits(): void
    {
        $types = ['title' => 'text', 'desc' => 'textarea', 'icon' => 'text'];

        foreach (config('school.join_us_benefit_items', []) as $index => $benefit) {
            foreach ($types as $field => $type) {
                Setting::put(
                    JoinUsSetting::fullKey("benefit_{$index}_{$field}"),
                    $benefit[$field] ?? '',
                    Setting::GROUP_JOIN_US,
                    $type,
                );
            }
        }
    }

    /**
     * Lima langkah alur SPMB.
     */
    private function seedAlur(): void
    {
        foreach (config('school.join_us_alur', []) as $index => $step) {
            Setting::put(
                JoinUsSetting::fullKey("alur_{$index}_title"),
                $step['title'] ?? '',
                Setting::GROUP_JOIN_US,
                'text',
            );

            Setting::put(
                JoinUsSetting::fullKey("alur_{$index}_desc"),
                $step['desc'] ?? '',
                Setting::GROUP_JOIN_US,
                'textarea',
            );
        }
    }

    /**
     * Lima pasang tanya jawab.
     */
    private function seedFaq(): void
    {
        foreach (config('school.join_us_faq', []) as $index => $faq) {
            Setting::put(
                JoinUsSetting::fullKey("faq_{$index}_question"),
                $faq['question'] ?? '',
                Setting::GROUP_JOIN_US,
                'text',
            );

            Setting::put(
                JoinUsSetting::fullKey("faq_{$index}_answer"),
                $faq['answer'] ?? '',
                Setting::GROUP_JOIN_US,
                'textarea',
            );
        }
    }

    /**
     * Tujuh organisasi siswa beserta 3 poin benefit masing-masing.
     */
    private function seedOrganizations(): void
    {
        foreach ($this->organizations() as $index => $organization) {
            $record = Organization::firstOrNew(['slug' => $organization['slug']]);

            $record->fill([
                'name' => $organization['name'],
                'abbreviation' => $organization['abbreviation'],
                'badge' => $organization['badge'] ?? null,
                'icon' => $organization['icon'] ?? null,
                // Deskripsi ditulis ulang dari config setiap kali seeder jalan.
                // Itu memang yang diinginkan: baris hasil seeding lama masih
                // membawa ketiga poin benefit menempel di ujung kalimat ini,
                // dan hanya penulisan ulang yang bisa membersihkannya.
                'description' => $organization['description'],
                'category' => 'siswa',
                'status' => Organization::STATUS_ACTIVE,
                'sort_order' => $index + 1,
            ]);

            // Poin hanya dipasang kalau kolomnya masih kosong, supaya
            // menjalankan ulang seeder tidak menimpa poin yang sudah disunting
            // admin lewat admin.organizations — pola yang sama dengan foto guru
            // di seedNormadaTeachers(). Baris lama yang kolom poinnya masih
            // kosong (karena dulu poinnya menempel di deskripsi) ikut terisi
            // di sini.
            if (blank($record->points)) {
                $record->points = $organization['points'] ?? [];
            }

            $record->save();
        }
    }

    /**
     * Urutan, ikon, dan teks pendek chip filter tiap mata pelajaran.
     *
     * Daftar ini kembar dengan yang ada di migrasi
     * 2026_09_30_000200_add_display_columns_to_subjects_table.php. Memang
     * sengaja disalin, bukan diambil dari satu sumber bersama: migrasi harus
     * tetap berjalan apa adanya walau kode aplikasi berubah nanti, jadi ia
     * tidak boleh bergantung pada kelas di app/. Salinan ini yang dipakai
     * untuk instalasi baru, karena pada `migrate:fresh --seed` backfill
     * migrasi berjalan lebih dulu — saat itu tabel subjects masih kosong.
     *
     * Urutannya bukan alfabetis dan tidak boleh "dirapikan": inilah urutan
     * chip yang dilihat pengunjung.
     *
     * @var array<string, array{0: string, 1: string|null}>
     */
    private const SUBJECT_CHIPS = [
        'Bahasa Indonesia' => ['book', null],
        'Bahasa Jawa' => ['scroll', null],
        'Bahasa Inggris' => ['language', null],
        'Matematika' => ['calculator', null],
        'PJOK / Olahraga' => ['volleyball', null],
        'Pendidikan Agama' => ['hands-praying', null],
        'PPKn & Sejarah' => ['landmark', null],
        'IPAS & Seni Budaya' => ['palette', 'IPAS & Seni'],
    ];

    /**
     * Sepuluh guru normada (mapel umum) dengan subject terhubung.
     */
    private function seedNormadaTeachers(): void
    {
        $urutanMapel = array_keys(self::SUBJECT_CHIPS);

        $namaGuruNormada = array_column($this->teachers(), 'name');
        Teacher::query()
            ->normada()
            ->whereNotIn('name', $namaGuruNormada)
            ->whereIn('name', [
                'Drs. Suparman, M.Pd.', 'Sri Rahayu, S.Pd.',
                'Hendra Kurniawan, S.Pd., M.Hum.', 'Dra. Tri Wahyuni, M.Pd.',
                'Agus Setiawan, S.Pd.', 'H. Muhammad Arifin, S.Ag., M.Pd.I.',
                'Drs. Bambang Sutrisno, M.Si.', 'Dewi Kartika, S.Pd., M.Sn.',
                'Anisa Nurhayati, S.Pd.', 'David Pratama, S.Pd., M.Ed.',
            ])
            ->update(['is_active' => false]);

        foreach ($this->teachers() as $index => $teacher) {
            $subject = Subject::firstOrCreate(
                ['slug' => Str::slug($teacher['subject'])],
                ['name' => $teacher['subject'], 'category' => 'normada'],
            );

            // Hanya diisi kalau belum pernah diisi, supaya menjalankan ulang
            // seeder tidak menimpa urutan/ikon yang sudah diatur staf lewat
            // menu Mata Pelajaran.
            //
            // Dibandingkan dengan === 0, bukan blank(): blank(0) bernilai
            // false di Laravel, jadi memakai blank() di sini membuat seluruh
            // blok ini tidak pernah berjalan dan kolomnya tetap kosong.
            if ((int) $subject->sort_order === 0) {
                [$icon, $chipLabel] = self::SUBJECT_CHIPS[$teacher['subject']] ?? [null, null];

                $subject->forceFill([
                    'sort_order' => array_search($teacher['subject'], $urutanMapel, true) + 1,
                    'icon' => $icon,
                    'chip_label' => $chipLabel,
                ])->save();
            }

            $record = Teacher::firstOrNew(['name' => $teacher['name']]);

            $record->fill([
                'position' => $teacher['position'],
                'description' => $teacher['description'],
                'subject_id' => $subject->id,
                'category' => Teacher::CATEGORY_NORMADA,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);

            // Foto contoh hanya dipasang kalau kolomnya masih kosong. Dengan
            // begitu menjalankan ulang seeder tidak menimpa foto yang sudah
            // diunggah admin lewat admin.teachers.
            if (blank($record->photo)) {
                $record->photo = $teacher['photo'];
            }

            $record->save();
        }
    }

    /**
     * Tujuh organisasi siswa, dibaca dari config('school.join_us_organizations').
     *
     * Sebelumnya daftar ini ditulis ulang di sini, padahal config memuat data
     * yang sama. Dua salinan itu berisiko berbeda diam-diam: kartu di halaman
     * publik membaca config, sedangkan tabel organizations diisi dari sini.
     * Sekarang keduanya berangkat dari satu sumber.
     *
     * @return array<int, array{name: string, slug: string, abbreviation: string, badge: string, icon: string, description: string, points: array<int, string>}>
     */
    private function organizations(): array
    {
        return config('school.join_us_organizations', []);
    }

    /**
     * @return array<int, array{photo: string, subject: string, name: string, position: string, description: string}>
     */
    private function teachers(): array
    {
        return [
            [
                'photo' => 'guru-normada/Murdiasih_B.Indo.JPG',
                'subject' => 'Bahasa Indonesia',
                'name' => 'Murdiasih',
                'position' => 'Guru Bahasa Indonesia',
                'description' => 'Mengampu mata pelajaran Bahasa Indonesia di SMK Negeri 1 Bantul.',
            ],
            [
                'photo' => 'guru-normada/Wahyuni_Sejarah.JPG',
                'subject' => 'PPKn & Sejarah',
                'name' => 'Wahyuni',
                'position' => 'Guru Sejarah',
                'description' => 'Mengampu mata pelajaran Sejarah di SMK Negeri 1 Bantul.',
            ],
            [
                'photo' => 'guru-normada/Tatik-Wardayati_PJOK.JPG',
                'subject' => 'PJOK / Olahraga',
                'name' => 'Tatik Wardayati, S.Pd.',
                'position' => 'Guru PJOK',
                'description' => 'Mengampu mata pelajaran Pendidikan Jasmani, Olahraga, dan Kesehatan di SMK Negeri 1 Bantul.',
            ],
            [
                'photo' => 'guru-normada/Yanu-Iswantara_PJOK.JPG',
                'subject' => 'PJOK / Olahraga',
                'name' => 'Yanu Iswantara',
                'position' => 'Guru PJOK',
                'description' => 'Mengampu mata pelajaran Pendidikan Jasmani, Olahraga, dan Kesehatan di SMK Negeri 1 Bantul.',
            ],
            [
                'photo' => 'guru-normada/Widodo_Pkn.JPG',
                'subject' => 'PPKn & Sejarah',
                'name' => 'Widodo',
                'position' => 'Guru PPKn',
                'description' => 'Mengampu mata pelajaran Pendidikan Pancasila dan Kewarganegaraan di SMK Negeri 1 Bantul.',
            ],
        ];
    }
}
