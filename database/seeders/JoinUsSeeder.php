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
 * Mengisi data halaman Join Us dari hasil migrasi situs statis:
 * benefit, 7 organisasi siswa, dan 10 guru normada.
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
                'photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=350&q=80',
                'subject' => 'Bahasa Indonesia',
                'name' => 'Drs. Suparman, M.Pd.',
                'position' => 'Guru Bahasa Indonesia — S2 Pendidikan Bahasa Indonesia, UNY',
                'description' => 'Pengajar senior Bahasa Indonesia berdedikasi tinggi dengan fokus pada literasi, tata bahasa jurnalistik, dan apresiasi sastra Indonesia. Pengalaman mengajar 18 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=350&q=80',
                'subject' => 'Bahasa Jawa',
                'name' => 'Sri Rahayu, S.Pd.',
                'position' => 'Guru Bahasa Jawa — S1 Pendidikan Bahasa Jawa, UNY',
                'description' => 'Pengampu mata pelajaran Bahasa Jawa yang aktif melestarikan budaya lokal melalui pembelajaran sastra, tembang, dan pewayangan. Pengalaman mengajar 10 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=350&q=80',
                'subject' => 'Bahasa Inggris',
                'name' => 'Hendra Kurniawan, S.Pd., M.Hum.',
                'position' => 'Guru Bahasa Inggris — S2 Sastra Inggris, UGM',
                'description' => 'Pengajar Bahasa Inggris dengan spesialisasi academic writing dan persiapan tes kemampuan bahasa untuk studi lanjut. Pengalaman mengajar 12 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?auto=format&fit=crop&w=350&q=80',
                'subject' => 'Matematika',
                'name' => 'Dra. Tri Wahyuni, M.Pd.',
                'position' => 'Guru Matematika — S2 Pendidikan Matematika, UNY',
                'description' => 'Pembimbing olimpiade matematika tingkat kabupaten dan provinsi dengan pendekatan pembelajaran logika terapan. Pengalaman mengajar 15 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=350&q=80',
                'subject' => 'PJOK / Olahraga',
                'name' => 'Agus Setiawan, S.Pd.',
                'position' => 'Guru PJOK — S1 Pendidikan Jasmani & Kesehatan, UNY',
                'description' => 'Pelatih kegiatan olahraga sekolah dan pembina ekstrakurikuler yang mendorong gaya hidup sehat serta sportivitas siswa. Pengalaman mengajar 9 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1552058544-f2b08422138a?auto=format&fit=crop&w=350&q=80',
                'subject' => 'Pendidikan Agama',
                'name' => 'H. Muhammad Arifin, S.Ag., M.Pd.I.',
                'position' => 'Guru Pendidikan Agama Islam — S2 Pendidikan Islam, UIN Sunan Kalijaga',
                'description' => 'Pembina kegiatan keagamaan sekolah dan pembimbing rohis dengan fokus pembinaan akhlak serta toleransi beragama. Pengalaman mengajar 14 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=350&q=80',
                'subject' => 'PPKn & Sejarah',
                'name' => 'Drs. Bambang Sutrisno, M.Si.',
                'position' => 'Guru PPKn & Sejarah — S2 Ketahanan Nasional, UGM',
                'description' => 'Pengajar PPKn dan Sejarah yang menekankan wawasan kebangsaan, berpikir kritis, serta pemahaman nilai-nilai Pancasila. Pengalaman mengajar 20 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=350&q=80',
                'subject' => 'IPAS & Seni Budaya',
                'name' => 'Dewi Kartika, S.Pd., M.Sn.',
                'position' => 'Guru IPAS & Seni Budaya — S2 Seni Pertunjukan, ISI Yogyakarta',
                'description' => 'Pengampu IPAS dan Seni Budaya yang aktif membina kegiatan seni pertunjukan dan pameran karya siswa. Pengalaman mengajar 11 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=350&q=80',
                'subject' => 'Bahasa Indonesia',
                'name' => 'Anisa Nurhayati, S.Pd.',
                'position' => 'Guru Bahasa Indonesia — S1 Pendidikan Bahasa & Sastra, UNY',
                'description' => 'Pengajar Bahasa Indonesia dengan pendekatan kreatif melalui jurnalistik sekolah dan lomba menulis siswa. Pengalaman mengajar 7 tahun.',
            ],
            [
                'photo' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=350&q=80',
                'subject' => 'Bahasa Inggris',
                'name' => 'David Pratama, S.Pd., M.Ed.',
                'position' => 'Guru Bahasa Inggris — S2 TESOL, Monash University',
                'description' => 'Pengajar Bahasa Inggris berlatar pendidikan internasional dengan fokus communicative English dan persiapan karier global. Pengalaman mengajar 8 tahun.',
            ],
        ];
    }
}
