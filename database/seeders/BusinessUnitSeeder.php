<?php

namespace Database\Seeders;

use App\Models\BusinessUnit;
use App\Support\BludPhoto;
use Illuminate\Database\Seeder;

/**
 * Seeder unit BLUD untuk halaman /blud.
 *
 * Data di bawah ini adalah isi halaman BLUD yang sebelumnya dikunci sebagai
 * array PHP di HomeController::blud(). Dipindahkan ke sini supaya halaman
 * publik membacanya dari tabel business_units dan bisa disunting admin.
 *
 * Foto disalin dari public/ ke disk publik, bukan dipindah: berkas aslinya
 * masih dipakai halaman lain, dan menundanya hanya akan merusak halaman itu.
 */
class BusinessUnitSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->units() as $index => $unit) {
            BusinessUnit::query()->firstOrCreate(
                ['name' => $unit['name']],
                [
                    'program' => $unit['program'],
                    'description' => $unit['description'],
                    'image' => BludPhoto::import($unit['source'], $unit['filename']),
                    'image_alt' => $unit['image_alt'],
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    /**
     * @return list<array{name: string, program: string|null, description: string, source: string, filename: string, image_alt: string}>
     */
    private function units(): array
    {
        return [
            [
                'name' => 'Skansaba IT Solution',
                'program' => 'Teknik Komputer & Jaringan (TKJ)',
                'description' => 'Layanan teknisi dan servis komputer yang menerima pesanan perbaikan laptop/PC, instalasi jaringan Wi-Fi, perawatan perangkat keras, hingga konfigurasi server.',
                'source' => 'foto-blud/skansaba_it_sol.jpeg',
                'filename' => 'skansaba_it_sol.jpeg',
                'image_alt' => 'Ruang teaching factory Teknik Komputer dan Jaringan',
            ],
            [
                'name' => 'Skansaba.DEV',
                'program' => 'Rekayasa Perangkat Lunak (RPL)',
                'description' => 'Layanan pembuatan software dan website, termasuk aplikasi web, aplikasi Android/mobile, serta sistem data untuk klien luar.',
                'source' => 'foto-blud/Skansaba.dev.jpeg',
                'filename' => 'Skansaba.dev.jpeg',
                'image_alt' => 'Ruang kerja Skansaba.DEV dengan komputer dan perangkat jaringan',
            ],
            [
                'name' => 'K-Tuba Digital Printing',
                'program' => 'Desain Komunikasi Visual (DKV)',
                'description' => 'Usaha percetakan digital yang menerima pesanan desain grafis, banner/spanduk, brosur, stiker, hingga sablon.',
                'source' => 'foto-blud/foto-ktuba.jpeg',
                'filename' => 'foto-ktuba.jpeg',
                'image_alt' => 'Layanan K-Tuba Digital Printing',
            ],
            [
                'name' => 'Skansaba Store',
                'program' => 'Bisnis Ritel & Digital Marketing',
                'description' => 'Toko ritel dan e-commerce sekolah yang menjual kebutuhan sekolah, Alat Tulis Kantor (ATK), serta produk wirausaha karya siswa.',
                'source' => 'foto-blud/skansabastore.jpeg',
                'filename' => 'skansabastore.jpeg',
                'image_alt' => 'Toko ritel dan e-commerce Skansaba Store SMK Negeri 1 Bantul',
            ],
            [
                'name' => 'SPOIN',
                'program' => 'Manajemen Perkantoran dan Layanan Bisnis (MPLB)',
                'description' => 'Unit layanan praktik perkantoran yang membantu kebutuhan administrasi, penataan dokumen, pengarsipan, dan layanan perkantoran lainnya.',
                'source' => 'foto-blud/spoin.jpeg',
                'filename' => 'spoin.jpeg',
                'image_alt' => 'Layanan perkantoran SPOIN SMK Negeri 1 Bantul',
            ],
            [
                'name' => 'LKM Mitra Siswa Abadi / Bank Mini',
                'program' => 'Akuntansi & Perbankan Syariah',
                'description' => 'Bank mini atau lembaga keuangan mikro sekolah sebagai tempat praktik transaksi keuangan, tabungan siswa, dan pengelolaan uang berbasis syariah.',
                'source' => 'foto-blud/bankmini.jpeg',
                'filename' => 'bankmini.jpeg',
                'image_alt' => 'Layanan bank mini LKM Mitra Siswa Abadi SMK Negeri 1 Bantul',
            ],
            [
                'name' => 'Bank BPD',
                'program' => 'Akuntansi (AKL)',
                'description' => 'Layanan perbankan untuk berbagai kebutuhan transaksi, pembayaran, simpan pinjam, dan layanan bank lainnya.',
                'source' => 'foto-blud/bankbantul.jpeg',
                'filename' => 'bankbantul.jpeg',
                'image_alt' => 'Layanan Bank BPD',
            ],
            [
                'name' => 'Cafetaria / Kantin Sekolah',
                'program' => null,
                'description' => 'Unit bisnis yang mengelola penyediaan makanan dan minuman, serta tata kelola kantin sehat di lingkungan sekolah.',
                'source' => 'foto-blud/foto-cafet.jpeg',
                'filename' => 'foto-cafet.jpeg',
                'image_alt' => 'Area kafetaria SMK Negeri 1 Bantul',
            ],
            [
                'name' => 'Remen Coffee',
                'program' => 'siswa-siswi SMK Negeri 1 Bantul',
                'description' => 'Kedai kopi milik sekolah yang terbuka untuk umum, sebagai tempat menikmati minuman kopi dan berkumpul.',
                'source' => 'foto-blud/remen.jpeg',
                'filename' => 'remen.jpeg',
                'image_alt' => 'Area Remen Coffee di SMK Negeri 1 Bantul',
            ],
        ];
    }
}
