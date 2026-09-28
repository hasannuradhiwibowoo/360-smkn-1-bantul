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
 * Data jurusan TIDAK di-seed di sini karena halaman publik memakai
 * config('school.programs') sebagai sumber tunggal (lihat SchoolContent::programs()).
 */
class JoinUsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedBenefits();
        $this->seedOrganizations();
        $this->seedNormadaTeachers();
    }

    /**
     * Enam kartu keunggulan.
     */
    private function seedBenefits(): void
    {
        foreach ($this->benefits() as $index => $benefit) {
            Setting::put(
                JoinUsSetting::fullKey("benefit_{$index}_title"),
                $benefit['title'],
                Setting::GROUP_JOIN_US,
                'text',
            );

            Setting::put(
                JoinUsSetting::fullKey("benefit_{$index}_desc"),
                $benefit['desc'],
                Setting::GROUP_JOIN_US,
                'textarea',
            );

            Setting::put(
                JoinUsSetting::fullKey("benefit_{$index}_icon"),
                $benefit['icon'],
                Setting::GROUP_JOIN_US,
                'text',
            );
        }
    }

    /**
     * Tujuh organisasi siswa beserta 3 poin benefit masing-masing.
     */
    private function seedOrganizations(): void
    {
        foreach ($this->organizations() as $index => $organization) {
            Organization::updateOrCreate(
                ['slug' => $organization['slug']],
                [
                    'name' => $organization['name'],
                    'abbreviation' => $organization['abbreviation'],
                    'description' => trim($organization['description']."\n\n".implode("\n", $organization['points'])),
                    'category' => 'siswa',
                    'status' => Organization::STATUS_ACTIVE,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    /**
     * Sepuluh guru normada (mapel umum) dengan subject terhubung.
     */
    private function seedNormadaTeachers(): void
    {
        foreach ($this->teachers() as $index => $teacher) {
            $subject = Subject::firstOrCreate(
                ['slug' => Str::slug($teacher['subject'])],
                ['name' => $teacher['subject'], 'category' => 'normada'],
            );

            Teacher::updateOrCreate(
                ['name' => $teacher['name']],
                [
                    'position' => $teacher['position'],
                    'description' => $teacher['description'],
                    'subject_id' => $subject->id,
                    'category' => Teacher::CATEGORY_NORMADA,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    /**
     * @return array<int, array{icon: string, title: string, desc: string}>
     */
    private function benefits(): array
    {
        return [
            [
                'icon' => 'id-card-clip',
                'title' => 'Sertifikasi BNSP & Lisensi Industri',
                'desc' => 'Lulusan tidak hanya mendapatkan ijazah formal, tetapi juga Sertifikat Kompetensi BNSP yang diakui oleh dunia kerja skala nasional dan internasional.',
            ],
            [
                'icon' => 'building-user',
                'title' => 'Bursa Kerja Khusus (BKK) & Magang',
                'desc' => 'Fasilitas penyaluran kerja langsung dan magang (PKL) di 50+ jaringan perusahaan ternama, BUMN, instansi pemerintah, dan startup terkemuka.',
            ],
            [
                'icon' => 'laptop-code',
                'title' => 'Fasilitas Modern & Teaching Factory',
                'desc' => 'Laboratorium komputer spesifikasi tinggi, studio multimedia, mini bank syariah real-action, serta business center untuk praktik bisnis nyata.',
            ],
            [
                'icon' => 'piggy-bank',
                'title' => 'Program Beasiswa Lengkap',
                'desc' => 'Tersedia beasiswa bagi siswa berprestasi akademik, non-akademik, beasiswa Program Indonesia Pintar (PIP), serta bantuan dana dari mitra industri.',
            ],
            [
                'icon' => 'users-gear',
                'title' => '15+ Ekstrakurikuler & Organisasi',
                'desc' => 'Wadah pengembangan bakat, kreativitas, kepemimpinan, serta ajang kompetisi hingga tingkat nasional melalui berbagai klub dan organisasi siswa.',
            ],
            [
                'icon' => 'route',
                'title' => 'Bimbingan Karir & Perguruan Tinggi',
                'desc' => 'Program bimbingan intensif bagi siswa yang ingin melanjutkan studi ke Perguruan Tinggi Negeri (PTN) favorit atau membangun wirausaha mandiri.',
            ],
        ];
    }

    /**
     * @return array<int, array{name: string, slug: string, abbreviation: string, description: string, points: array<int, string>}>
     */
    private function organizations(): array
    {
        return [
            [
                'name' => 'OSIS (Organisasi Siswa Intra Sekolah)',
                'slug' => 'osis',
                'abbreviation' => 'OSIS',
                'description' => 'Wadah utama penggerak seluruh aktivitas kesiswaan, penyelenggara event sekolah, bakti sosial, dan pilar kepemimpinan siswa.',
                'points' => [
                    'Pengalaman kepemimpinan & manajemen event nasional',
                    'Sertifikat Pengurus OSIS resmi untuk jalur prestasi',
                    'Kemampuan publik speaking dan negosiasi tinggi',
                ],
            ],
            [
                'name' => 'Pramuka (Gudep SMKN 1 Bantul)',
                'slug' => 'pramuka',
                'abbreviation' => 'Pramuka',
                'description' => 'Pendidikan karakter kedisiplinan, perkemahan bakti, latihan keterampilan outdoor, survival skill, serta kegiatan kemanusiaan.',
                'points' => [
                    'Kedisiplinan tinggi, kemandirian, & kerja sama tim',
                    'Sertifikat Syarat Kecakapan Umum (SKU) Pramuka Penegak',
                    'Peluang mengikuti Raimuna & Kemah Budaya Nasional',
                ],
            ],
            [
                'name' => 'Rohis (Rohani Islam)',
                'slug' => 'rohis',
                'abbreviation' => 'Rohis',
                'description' => 'Pembinaan keimanan dan ketakwaan, kajian rutin, tahsin Al-Qur\'an, serta kegiatan sosial keagamaan di lingkungan sekolah.',
                'points' => [
                    'Pembinaan akhlak & peningkatan ibadah harian',
                    'Kemampuan public speaking dakwah dan kepemimpinan religius',
                    'Terlibat aktif dalam kegiatan sosial keagamaan',
                ],
            ],
            [
                'name' => 'PMR (Palang Merah Remaja)',
                'slug' => 'pmr',
                'abbreviation' => 'PMR',
                'description' => 'Pelatihan pertolongan pertama, kesehatan remaja, donor darah, serta kegiatan kemanusiaan bersama PMI.',
                'points' => [
                    'Sertifikasi keterampilan pertolongan pertama (P3K)',
                    'Kemampuan kerja sama tim dalam situasi darurat',
                    'Jiwa sosial dan kepedulian terhadap sesama yang tinggi',
                ],
            ],
            [
                'name' => 'Paskibra (Pasukan Pengibar Bendera)',
                'slug' => 'paskibra',
                'abbreviation' => 'Paskibra',
                'description' => 'Latihan kedisiplinan, baris-berbaris, dan ketangkasan dengan peluang menjadi pengibar bendera pada upacara tingkat sekolah hingga kabupaten.',
                'points' => [
                    'Kedisiplinan fisik dan mental yang terlatih',
                    'Peluang mewakili sekolah di tingkat kabupaten / provinsi',
                    'Postur, ketangkasan, dan kepercayaan diri meningkat',
                ],
            ],
            [
                'name' => 'IT & Cyber Tech Club',
                'slug' => 'it-cyber-tech-club',
                'abbreviation' => 'IT Club',
                'description' => 'Klub belajar pemrograman, keamanan siber, robotika, dan persiapan kompetisi IT tingkat nasional seperti LKS dan CTF.',
                'points' => [
                    'Portofolio proyek pemrograman dan keamanan siber',
                    'Persiapan kompetisi IT nasional (LKS, CTF, robotik)',
                    'Kemampuan problem solving dan berpikir komputasional',
                ],
            ],
            [
                'name' => 'English Study Club (ESC)',
                'slug' => 'english-study-club',
                'abbreviation' => 'ESC',
                'description' => 'Pengembangan kemampuan bahasa Inggris melalui debat, speech, story telling, serta persiapan lomba dan uji kompetensi bahasa.',
                'points' => [
                    'Kemampuan berbicara bahasa Inggris yang lebih percaya diri',
                    'Persiapan lomba debat & speech tingkat nasional',
                    'Nilai tambah untuk studi lanjut dan dunia kerja global',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{subject: string, name: string, position: string, description: string}>
     */
    private function teachers(): array
    {
        return [
            [
                'subject' => 'Bahasa Indonesia',
                'name' => 'Drs. Suparman, M.Pd.',
                'position' => 'Guru Bahasa Indonesia — S2 Pendidikan Bahasa Indonesia, UNY',
                'description' => 'Pengajar senior Bahasa Indonesia berdedikasi tinggi dengan fokus pada literasi, tata bahasa jurnalistik, dan apresiasi sastra Indonesia. Pengalaman mengajar 18 tahun.',
            ],
            [
                'subject' => 'Bahasa Jawa',
                'name' => 'Sri Rahayu, S.Pd.',
                'position' => 'Guru Bahasa Jawa — S1 Pendidikan Bahasa Jawa, UNY',
                'description' => 'Pengampu mata pelajaran Bahasa Jawa yang aktif melestarikan budaya lokal melalui pembelajaran sastra, tembang, dan pewayangan. Pengalaman mengajar 10 tahun.',
            ],
            [
                'subject' => 'Bahasa Inggris',
                'name' => 'Hendra Kurniawan, S.Pd., M.Hum.',
                'position' => 'Guru Bahasa Inggris — S2 Sastra Inggris, UGM',
                'description' => 'Pengajar Bahasa Inggris dengan spesialisasi academic writing dan persiapan tes kemampuan bahasa untuk studi lanjut. Pengalaman mengajar 12 tahun.',
            ],
            [
                'subject' => 'Matematika',
                'name' => 'Dra. Tri Wahyuni, M.Pd.',
                'position' => 'Guru Matematika — S2 Pendidikan Matematika, UNY',
                'description' => 'Pembimbing olimpiade matematika tingkat kabupaten dan provinsi dengan pendekatan pembelajaran logika terapan. Pengalaman mengajar 15 tahun.',
            ],
            [
                'subject' => 'PJOK / Olahraga',
                'name' => 'Agus Setiawan, S.Pd.',
                'position' => 'Guru PJOK — S1 Pendidikan Jasmani & Kesehatan, UNY',
                'description' => 'Pelatih kegiatan olahraga sekolah dan pembina ekstrakurikuler yang mendorong gaya hidup sehat serta sportivitas siswa. Pengalaman mengajar 9 tahun.',
            ],
            [
                'subject' => 'Pendidikan Agama',
                'name' => 'H. Muhammad Arifin, S.Ag., M.Pd.I.',
                'position' => 'Guru Pendidikan Agama Islam — S2 Pendidikan Islam, UIN Sunan Kalijaga',
                'description' => 'Pembina kegiatan keagamaan sekolah dan pembimbing rohis dengan fokus pembinaan akhlak serta toleransi beragama. Pengalaman mengajar 14 tahun.',
            ],
            [
                'subject' => 'PPKn & Sejarah',
                'name' => 'Drs. Bambang Sutrisno, M.Si.',
                'position' => 'Guru PPKn & Sejarah — S2 Ketahanan Nasional, UGM',
                'description' => 'Pengajar PPKn dan Sejarah yang menekankan wawasan kebangsaan, berpikir kritis, serta pemahaman nilai-nilai Pancasila. Pengalaman mengajar 20 tahun.',
            ],
            [
                'subject' => 'IPAS & Seni Budaya',
                'name' => 'Dewi Kartika, S.Pd., M.Sn.',
                'position' => 'Guru IPAS & Seni Budaya — S2 Seni Pertunjukan, ISI Yogyakarta',
                'description' => 'Pengampu IPAS dan Seni Budaya yang aktif membina kegiatan seni pertunjukan dan pameran karya siswa. Pengalaman mengajar 11 tahun.',
            ],
            [
                'subject' => 'Bahasa Indonesia',
                'name' => 'Anisa Nurhayati, S.Pd.',
                'position' => 'Guru Bahasa Indonesia — S1 Pendidikan Bahasa & Sastra, UNY',
                'description' => 'Pengajar Bahasa Indonesia dengan pendekatan kreatif melalui jurnalistik sekolah dan lomba menulis siswa. Pengalaman mengajar 7 tahun.',
            ],
            [
                'subject' => 'Bahasa Inggris',
                'name' => 'David Pratama, S.Pd., M.Ed.',
                'position' => 'Guru Bahasa Inggris — S2 TESOL, Monash University',
                'description' => 'Pengajar Bahasa Inggris berlatar pendidikan internasional dengan fokus communicative English dan persiapan karier global. Pengalaman mengajar 8 tahun.',
            ],
        ];
    }
}
