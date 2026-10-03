<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

/**
 * Isi kartu jurusan di halaman Join Us: 8 program keahlian + 24 guru pengajar.
 *
 * Sebelumnya kedelapan kartu itu ditulis langsung di dalam partial Blade
 * (sekitar 700 baris), jadi tidak ada satu pun isinya yang bisa diubah admin.
 * Seeder ini memindahkan isi yang sama ke database supaya bisa disunting lewat
 * admin.study-programs dan admin.teachers, tanpa mengubah tampilan halaman:
 * seluruh teks, urutan, dan URL foto disalin apa adanya dari markup aslinya.
 *
 * Pencocokan program memakai `short_name` (RPL, TKJ, …), bukan `name` atau
 * `slug`, karena dua alasan nyata pada data sekolah ini:
 *   - "Teknik Komputer dan Jaringan" (database) vs "Teknik Komputer & Jaringan" (kartu)
 *   - "Akuntansi & Keuangan Lembaga" (kartu) vs "Akuntansi" (database)
 * Kedelapan short_name unik dan sudah terisi, jadi kode itu yang paling andal.
 * Dengan begitu `name` dan `slug` yang sudah ada tidak perlu diubah, sehingga
 * URL halaman jurusan tetap sama dan tidak ada tautan yang mati.
 */
class JoinUsProgramSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPrograms();
    }

    private function seedPrograms(): void
    {
        foreach ($this->programs() as $index => $data) {
            $program = StudyProgram::query()->where('short_name', $data['short_name'])->first();

            if ($program === null) {
                // Program baru dibuat lengkap dengan slug otomatis dari model.
                $program = new StudyProgram(['name' => $data['name'], 'short_name' => $data['short_name']]);
            }

            $program->fill([
                'description' => $data['description'],
                'what_is_learned' => $data['what_is_learned'],
                'career_prospects' => $data['career_prospects'],
                'icon' => $data['icon'],
                // Urutan kartu di halaman mengikuti urutan di dokumen aslinya,
                // bukan urutan id di database.
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);

            // Foto hanya dipasang kalau kolomnya masih kosong, supaya foto yang
            // sudah diunggah admin lewat admin.study-programs tidak tertimpa
            // saat seeder dijalankan ulang.
            if (blank($program->image)) {
                $program->image = $data['image'];
            }

            // Dokumentasi foto pakai perlakuan sama seperti `image`: hanya
            // diisi kalau masih kosong, supaya foto yang diganti admin tidak
            // tertimpa saat seeder dijalankan ulang.
            if (blank($program->gallery) && filled($data['gallery'] ?? null)) {
                $program->gallery = $data['gallery'];
            }

            $program->save();

            $this->seedTeachers($program, $data['teachers']);
        }
    }

    /**
     * @param  array<int, array{name: string, photo: string, position: string, expertise: string, description: string}>  $teachers
     */
    private function seedTeachers(StudyProgram $program, array $teachers): void
    {
        foreach ($teachers as $index => $data) {
            $record = Teacher::firstOrNew(['name' => $data['name']]);

            $record->fill([
                'study_program_id' => $program->id,
                'category' => Teacher::CATEGORY_KEJURUAN,
                'position' => $data['position'],
                'expertise' => $data['expertise'],
                'description' => $data['description'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);

            if (blank($record->photo)) {
                $record->photo = $data['photo'];
            }

            $record->save();
        }
    }

    /**
     * Delapan program keahlian, disalin dari markup kartu jurusan.
     *
     * @return array<int, array<string, mixed>>
     */
    private function programs(): array
    {
        return [
            [
                'short_name' => 'RPL',
                'name' => 'Rekayasa Perangkat Lunak',
                'icon' => 'code',
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=70',
                // Pilot dokumentasi foto halaman jurusan (baru untuk RPL).
                'gallery' => [
                    'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=70',
                    'https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?auto=format&fit=crop&w=1200&q=70',
                    'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=70',
                    'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=70',
                ],
                'description' => 'Fokus pada pembuatan software, aplikasi web, mobile app, UI/UX design, dan basis data modern.',
                'what_is_learned' => [
                    'Pemrograman Web (HTML, CSS, JavaScript, Framework React/Laravel)',
                    'Pemrograman Aplikasi Mobile (Android / Flutter)',
                    'Desain Antarmuka & Pengalaman Pengguna (UI/UX)',
                    'Pengelolaan Basis Data (MySQL, PostgreSQL, Firebase)',
                    'Object Oriented Programming & Algoritma Lanjut',
                ],
                'career_prospects' => [
                    'Full-Stack Web Developer',
                    'Mobile App Developer',
                    'UI/UX Designer',
                    'Software QA Tester',
                    'Database Administrator',
                ],
                'teachers' => [
                    [
                        'name' => 'Drs. Eko Prasetyo, M.Kom',
                        'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Ketua Program Keahlian',
                        'expertise' => 'web architecture, software engineering, cloud systems.',
                        'description' => '12+ tahun mengajar. Membimbing siswa juara LKS IT Software Solution.',
                    ],
                    [
                        'name' => 'Rina Kusumawati, S.Kom., M.T.',
                        'photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'pemrograman mobile, Flutter, Android native.',
                        'description' => 'Mendampingi proyek aplikasi mobile dan tugas akhir berbasis kebutuhan industri.',
                    ],
                    [
                        'name' => 'Yoga Pratama, S.Kom.',
                        'photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing Coding Club',
                        'expertise' => 'frontend development, React, UI implementation.',
                        'description' => 'Mendampingi siswa di kompetisi web design dan proyek open source sekolah.',
                    ],
                ],
            ],
            [
                'short_name' => 'TKJ',
                'name' => 'Teknik Komputer & Jaringan',
                'icon' => 'network-wired',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=70',
                'description' => 'Pendalaman arsitektur jaringan komputer, keamanan siber, administrator server, dan teknologi Fiber Optic.',
                'what_is_learned' => [
                    'Administrasi Infrastruktur Jaringan (MikroTik & Cisco)',
                    'Pengoperasian & Keamanan Server Linux/Windows',
                    'Instalasi & Splicing Jaringan Fiber Optic',
                    'Fundamentals Cyber Security & Ethical Hacking',
                    'Cloud Computing & Internet of Things (IoT)',
                ],
                'career_prospects' => [
                    'Network Engineer',
                    'System Administrator',
                    'Cyber Security Specialist',
                    'Fiber Optic Technician',
                    'IT Support Specialist',
                ],
                'teachers' => [
                    [
                        'name' => 'Rahmad Hidayat, S.ST., M.T.',
                        'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Koordinator Lab Jaringan',
                        'expertise' => 'jaringan Cisco, MikroTik MTCNA, keamanan server.',
                        'description' => 'Praktisi jaringan tersertifikasi internasional. Fokus pada infrastruktur jaringan modern.',
                    ],
                    [
                        'name' => 'Slamet Riyadi, S.Kom., M.Kom.',
                        'photo' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'fiber optic, routing MikroTik, routing Cisco.',
                        'description' => 'Instruktur instalasi jaringan. Pembimbing siswa di uji kompetensi keahlian.',
                    ],
                    [
                        'name' => 'Dwi Lestari, S.T.',
                        'photo' => 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing Laboratorium',
                        'expertise' => 'keamanan siber, server Linux, administrasi jaringan.',
                        'description' => 'Mengelola laboratorium jaringan sekolah. Melatih simulasi pengujian keamanan dasar.',
                    ],
                ],
            ],
            [
                'short_name' => 'LPS',
                'name' => 'Layanan Perbankan Syariah',
                'icon' => 'coins',
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=800&q=70',
                'description' => 'Menguasai transaksi keuangan syariah, operasional teller & customer service bank syariah, serta manajemen microfinance.',
                'what_is_learned' => [
                    'Akad dan Pengelolaan Keuangan Syariah (Mudharabah, Musyarakah, dll)',
                    'Simulasi Operasional Bank & Praktik Mini Bank',
                    'Pelayanan Nasabah (Customer Service & Frontliner)',
                    'Akuntansi & Penyusunan Laporan Keuangan Lembaga Syariah',
                    'Manajemen BMT & Lembaga Keuangan Mikro Syariah',
                ],
                'career_prospects' => [
                    'Teller Bank Syariah',
                    'Customer Service Bank',
                    'Staff Akuntansi Syariah',
                    'Financial Advisor',
                    'Pengelola BMT & Koperasi',
                ],
                'teachers' => [
                    [
                        'name' => 'Hj. Siti Nurjanah, S.E., M.Si.',
                        'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing Mini Bank Syariah',
                        'expertise' => 'keuangan syariah, microbanking, relasi nasabah.',
                        'description' => 'Pakar transaksi keuangan syariah. Mendampingi laboratorium perbankan sekolah.',
                    ],
                    [
                        'name' => 'Ahmad Fauzi, S.E.',
                        'photo' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'akuntansi perbankan, analisis kredit, operasional teller.',
                        'description' => 'Membimbing simulasi transaksi perbankan dan pelayanan nasabah di mini bank.',
                    ],
                    [
                        'name' => 'Ratna Puspita, S.E., M.M.',
                        'photo' => 'https://images.unsplash.com/photo-1552058544-f2b08422138a?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing PKL',
                        'expertise' => 'manajemen keuangan, pasar modal, asuransi syariah.',
                        'description' => 'Menjembatani siswa dengan industri perbankan dan lembaga keuangan mitra.',
                    ],
                ],
            ],
            [
                'short_name' => 'BD',
                'name' => 'Bisnis Digital',
                'icon' => 'chart-line',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=70',
                'description' => 'Mengembangkan strategi pemasaran online, pengelolaan marketplace, social media marketing, dan bisnis e-commerce.',
                'what_is_learned' => [
                    'Digital Marketing & Social Media Management (Instagram, TikTok, Meta Ads)',
                    'Search Engine Optimization (SEO) & Copywriting',
                    'Operasional Marketplace & E-Commerce Store Management',
                    'Digital Content Creation & Live Streaming Commerce',
                    'Analisis Data Penjualan & Digital Advertising',
                ],
                'career_prospects' => [
                    'Digital Marketer',
                    'Social Media Specialist',
                    'E-Commerce Specialist',
                    'SEO Content Creator',
                    'Digital Entrepreneur',
                ],
                'teachers' => [
                    [
                        'name' => 'Andi Wijaya, S.Pd., M.M.',
                        'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Ketua Konsentrasi',
                        'expertise' => 'operasional e-commerce, performance marketing, SEO.',
                        'description' => 'Praktisi digital marketing. Mendampingi siswa membangun toko online dan startup.',
                    ],
                    [
                        'name' => 'Nadia Safira, S.E., M.B.A.',
                        'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'digital marketing, e-commerce, business analytics.',
                        'description' => 'Mendampingi siswa mengelola toko online sekolah dan strategi pemasaran digital.',
                    ],
                    [
                        'name' => 'Rizky Ramadhan, S.Kom.',
                        'photo' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing Startup',
                        'expertise' => 'social media marketing, copywriting, SEO.',
                        'description' => 'Melatih siswa membangun brand digital dan mengikuti kompetisi rencana bisnis.',
                    ],
                ],
            ],
            [
                'short_name' => 'BR',
                'name' => 'Bisnis Ritel',
                'icon' => 'store',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=800&q=70',
                'description' => 'Pengelolaan manajemen toko ritel modern, penataan produk (visual merchandising), serta pelayanan kasir POS modern.',
                'what_is_learned' => [
                    'Management Ritel Modern & Supply Chain Management',
                    'Visual Merchandising (Penataan Display Produk)',
                    'Pengoperasian Mesin Kasir & Point of Sale (POS) System',
                    'Pengelolaan Stok Barang (Inventory Control)',
                    'Service Excellence & Manajemen Kepuasan Pelanggan',
                ],
                'career_prospects' => [
                    'Store Manager / Supervisor',
                    'Visual Merchandiser',
                    'Inventory Control Staff',
                    'Head Cashier Modern Store',
                    'Wirausahawan Ritel',
                ],
                'teachers' => [
                    [
                        'name' => 'Budi Santoso, S.E.',
                        'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pengelola Business Center',
                        'expertise' => 'manajemen ritel, kontrol inventaris, sistem POS.',
                        'description' => 'Praktisi manajemen ritel modern. Membimbing siswa mengelola mini-market sekolah.',
                    ],
                    [
                        'name' => 'Sari Wulandari, S.Pd.',
                        'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'manajemen ritel, visual merchandising, pelayanan konsumen.',
                        'description' => 'Mengelola business center sekolah. Melatih siswa praktik pelayanan konsumen.',
                    ],
                    [
                        'name' => 'Hendra Gunawan, S.E.',
                        'photo' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing Praktik',
                        'expertise' => 'supply chain, manajemen stok, kasir digital.',
                        'description' => 'Membimbing pengelolaan stok, penataan produk, dan transaksi ritel modern.',
                    ],
                ],
            ],
            [
                'short_name' => 'AKL',
                'name' => 'Akuntansi & Keuangan Lembaga',
                'icon' => 'calculator',
                'image' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=800&q=70',
                'description' => 'Penyusunan laporan keuangan akurat, sistem perpajakan, komputer akuntansi (MYOB/Accurate), serta analisis audit.',
                'what_is_learned' => [
                    'Siklus Akuntansi Perusahaan Jasa, Dagang & Manufaktur',
                    'Pengoperasian Software Komputer Akuntansi (MYOB / Accurate)',
                    'Administrasi Perpajakan Indonesia (PPh, PPN, e-SPT)',
                    'Akuntansi Keuangan Pemerintah & Lembaga Nirlaba',
                    'Audit Keuangan Dasar & Analisis Laporan Keuangan',
                ],
                'career_prospects' => [
                    'Junior Accountant',
                    'Tax Officer / Admin Pajak',
                    'Financial Auditor Assistant',
                    'Payroll & Staff Ledger',
                    'Analisis Keuangan Publik',
                ],
                'teachers' => [
                    [
                        'name' => 'Dra. Endang Sri Wahyuni, M.Pd.',
                        'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Asesor Kompetensi LSP',
                        'expertise' => 'akuntansi keuangan, administrasi pajak, MYOB.',
                        'description' => 'Asesor LSP Akuntansi Nasional. Telah meluluskan ribuan akuntan muda.',
                    ],
                    [
                        'name' => 'Bambang Riyanto, S.Pd., M.Ak.',
                        'photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'akuntansi keuangan, perpajakan, aplikasi Accurate.',
                        'description' => 'Menyiapkan siswa menghadapi sertifikasi akuntansi dan praktik pembukuan.',
                    ],
                    [
                        'name' => 'Fitri Handayani, S.E.',
                        'photo' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing LSP',
                        'expertise' => 'auditing, akuntansi biaya, laporan keuangan.',
                        'description' => 'Mendampingi siswa menyusun laporan keuangan dan asesmen kompetensi BNSP.',
                    ],
                ],
            ],
            [
                'short_name' => 'DKV',
                'name' => 'Desain Komunikasi Visual',
                'icon' => 'pen-nib',
                'image' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=800&q=70',
                'description' => 'Eksplorasi kreativitas melalui desain grafis, ilustrasi digital, videografi, perancangan brand identity, dan animasi.',
                'what_is_learned' => [
                    'Desain Grafis & Typography (Photoshop, Illustrator, CorelDRAW)',
                    'Ilustrasi Digital & Character Design',
                    'Fotografi Studio & Videografi Komersial',
                    'Branding, Logo Design & Visual Identity Systems',
                    'Motion Graphic & Animasi 2D/3D Basic',
                ],
                'career_prospects' => [
                    'Graphic Designer',
                    'Digital Illustrator',
                    'Video Editor & Videographer',
                    'Brand Identity Specialist',
                    'Creative Content Creator',
                ],
                'teachers' => [
                    [
                        'name' => 'Farhan Kurniawan, S.Sn., M.Ds.',
                        'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Kepala Studio Kreatif',
                        'expertise' => 'desain grafis, motion graphics, visual branding.',
                        'description' => 'Desainer dan videografer profesional. Pembimbing lomba LKS Design.',
                    ],
                    [
                        'name' => 'Arif Maulana, S.Ds.',
                        'photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'desain grafis, Adobe Creative Suite, tipografi.',
                        'description' => 'Membimbing karya visual sekolah dan lomba desain poster tingkat provinsi.',
                    ],
                    [
                        'name' => 'Maya Anggraini, S.Sn.',
                        'photo' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing Studio Kreatif',
                        'expertise' => 'fotografi, videografi, motion graphics.',
                        'description' => 'Mengelola studio kreatif sekolah. Melatih produksi konten visual media sosial.',
                    ],
                ],
            ],
            [
                'short_name' => 'MP',
                'name' => 'Manajemen Perkantoran',
                'icon' => 'file-signature',
                'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=800&q=70',
                'description' => 'Pengelolaan tata kelola administrasi perkantoran modern, kearsipan digital (E-Filing), public relations, dan layanan bisnis.',
                'what_is_learned' => [
                    'Otomatisasi Tata Kelola Perkantoran & Kearsipan Digital (E-Filing System)',
                    'Administrasi Keuangan Perkantoran & Pengelolaan Agenda Rapat/Dinas',
                    'Komunikasi Bisnis, Public Relations & Service Excellence Front Office',
                    'Pengoperasian Aplikasi Office Modern (Microsoft 365, Google Workspace, Typist 10 Jari)',
                    'Manajemen Logistik Perkantoran & Protokoler Kepresidensial/Instansi',
                ],
                'career_prospects' => [
                    'Administrative Assistant',
                    'Executive Secretary / Sekretaris Direksi',
                    'Public Relations Officer',
                    'Front Office & Guest Relations',
                    'E-Filing & Records Specialist',
                ],
                'teachers' => [
                    [
                        'name' => 'Drs. Hj. Nurul Hidayah, M.Pd.',
                        'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Ketua Program Keahlian',
                        'expertise' => 'office automation, kearsipan digital, public relations.',
                        'description' => 'Asesor kompetensi perkantoran nasional. Membimbing juara LKS Office Administration.',
                    ],
                    [
                        'name' => 'Lilis Suryani, S.Pd., M.M.',
                        'photo' => 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Guru Produktif',
                        'expertise' => 'kearsipan digital, korespondensi, manajemen agenda.',
                        'description' => 'Melatih administrasi perkantoran modern dan otomatisasi tata kelola dokumen.',
                    ],
                    [
                        'name' => 'Taufik Hidayat, S.Kom.',
                        'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80',
                        'position' => 'Pembimbing Otomatisasi',
                        'expertise' => 'Microsoft Office, aplikasi perkantoran, pengolahan data.',
                        'description' => 'Mendampingi praktik pengelolaan data dan administrasi berbasis teknologi.',
                    ],
                ],
            ],
        ];
    }
}
