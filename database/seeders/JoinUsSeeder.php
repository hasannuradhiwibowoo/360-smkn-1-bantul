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
     * Daftar mata pelajaran normada berurutan beserta teks pendek chip-nya.
     *
     * Kembar dengan migrasi 2026_10_14_000300_update_normada_subject_list.php.
     * Sengaja disalin, bukan diambil dari satu sumber bersama: migrasi harus
     * tetap berjalan apa adanya walau kode aplikasi berubah nanti. Salinan ini
     * yang dipakai untuk instalasi baru.
     *
     * Urutannya bukan alfabetis dan tidak boleh "dirapikan": inilah urutan
     * chip yang dilihat pengunjung. Teks pendek hanya dipakai chip filter;
     * nama penuh tetap yang tampil di dropdown admin dan badge kartu guru.
     *
     * @var array<string, string|null> nama => teks pendek chip
     */
    private const SUBJECTS = [
        'Pendidikan Agama dan Budi Pekerti' => 'Pendidikan Agama',
        'Pendidikan Pancasila dan Kewarganegaraan (PPKn)' => 'PPKn',
        'Bahasa Indonesia' => null,
        'Matematika' => null,
        'Bahasa Inggris' => null,
        'Sejarah' => null,
        'IPAS' => null,
        'Seni Budaya' => null,
        'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)' => 'PJOK',
        'Bahasa Jawa' => null,
    ];

    /**
     * Seluruh mapel normada, dibuat lebih dulu sebelum guru dihubungkan.
     *
     * Dipisah dari seedNormadaTeachers() supaya instalasi baru tetap punya
     * daftar mapel lengkap walau belum semua mapel punya guru — itulah daftar
     * yang muncul sebagai pilihan di formulir guru admin dan di menu Mata
     * Pelajaran.
     *
     * Kolom tampilan hanya diisi bila sort_order-nya masih 0, supaya
     * menjalankan ulang seeder tidak menimpa urutan/teks yang sudah diatur
     * staf lewat menu Mata Pelajaran.
     */
    private function seedSubjects(): void
    {
        foreach (array_keys(self::SUBJECTS) as $index => $name) {
            $subject = Subject::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'category' => 'normada'],
            );

            // Dibandingkan dengan === 0, bukan blank(): blank(0) bernilai false
            // di Laravel, jadi memakai blank() membuat blok ini tidak pernah
            // berjalan dan kolomnya tetap kosong.
            if ((int) $subject->sort_order === 0) {
                $subject->forceFill([
                    'sort_order' => $index + 1,
                    'chip_label' => self::SUBJECTS[$name],
                ])->save();
            }
        }
    }

    /**
     * Guru normada (mapel umum) dengan subject terhubung.
     */
    private function seedNormadaTeachers(): void
    {
        $this->seedSubjects();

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
                'subject' => 'Pendidikan Pancasila dan Kewarganegaraan (PPKn)',
                'name' => 'Wahyuni',
                'position' => 'Guru Sejarah',
                'description' => 'Mengampu mata pelajaran Sejarah di SMK Negeri 1 Bantul.',
            ],
            [
                'photo' => 'guru-normada/Tatik-Wardayati_PJOK.JPG',
                'subject' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',
                'name' => 'Tatik Wardayati, S.Pd.',
                'position' => 'Guru PJOK',
                'description' => 'Mengampu mata pelajaran Pendidikan Jasmani, Olahraga, dan Kesehatan di SMK Negeri 1 Bantul.',
            ],
            [
                'photo' => 'guru-normada/Yanu-Iswantara_PJOK.JPG',
                'subject' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',
                'name' => 'Yanu Iswantara',
                'position' => 'Guru PJOK',
                'description' => 'Mengampu mata pelajaran Pendidikan Jasmani, Olahraga, dan Kesehatan di SMK Negeri 1 Bantul.',
            ],
            [
                'photo' => 'guru-normada/Widodo_Pkn.JPG',
                'subject' => 'Pendidikan Pancasila dan Kewarganegaraan (PPKn)',
                'name' => 'Widodo',
                'position' => 'Guru PPKn',
                'description' => 'Mengampu mata pelajaran Pendidikan Pancasila dan Kewarganegaraan di SMK Negeri 1 Bantul.',
            ],
        ];
    }
}
