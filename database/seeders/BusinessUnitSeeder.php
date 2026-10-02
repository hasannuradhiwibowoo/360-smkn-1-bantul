<?php

namespace Database\Seeders;

use App\Models\BusinessUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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
    /**
     * Folder salinan foto di dalam disk publik. Harus sama dengan folder
     * upload yang dideklarasikan BusinessUnitController, supaya foto hasil
     * seeder dan hasil unggahan admin bercampur di satu tempat.
     */
    private const IMAGE_DIRECTORY = 'blud';

    public function run(): void
    {
        foreach ($this->units() as $index => $unit) {
            BusinessUnit::query()->firstOrCreate(
                ['name' => $unit['name']],
                [
                    'program' => $unit['program'],
                    'description' => $unit['description'],
                    'image' => $this->importImage($unit['source'], $unit['filename']),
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
                'source' => 'panoramas/optimized/kopsis.jpg',
                'filename' => 'kopsis.jpg',
                'image_alt' => 'Koperasi sekolah SMK Negeri 1 Bantul',
            ],
            [
                'name' => 'SPOIN',
                'program' => 'Manajemen Perkantoran dan Layanan Bisnis (MPLB)',
                'description' => 'Unit layanan praktik perkantoran yang membantu kebutuhan administrasi, penataan dokumen, pengarsipan, dan layanan perkantoran lainnya.',
                'source' => 'panoramas/optimized/ruangarsip.jpg',
                'filename' => 'ruangarsip.jpg',
                'image_alt' => 'Ruang arsip SMK Negeri 1 Bantul',
            ],
            [
                'name' => 'LKM Mitra Siswa Abadi / Bank Mini',
                'program' => 'Akuntansi & Perbankan Syariah',
                'description' => 'Bank mini atau lembaga keuangan mikro sekolah sebagai tempat praktik transaksi keuangan, tabungan siswa, dan pengelolaan uang berbasis syariah.',
                'source' => 'panoramas/optimized/ruangbankmini.jpg',
                'filename' => 'ruangbankmini.jpg',
                'image_alt' => 'Ruang Bank Mini SMK Negeri 1 Bantul',
            ],
            [
                'name' => 'Bank BPD',
                'program' => 'Akuntansi (AKL)',
                'description' => 'Layanan perbankan untuk berbagai kebutuhan transaksi, pembayaran, simpan pinjam, dan layanan bank lainnya.',
                'source' => 'panoramas/optimized/bankbantul.jpg',
                'filename' => 'bankbantul.jpg',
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
                'source' => 'panoramas/optimized/ruangdak-kafetaria-tanggaruang16.jpg',
                'filename' => 'ruangdak-kafetaria-tanggaruang16.jpg',
                'image_alt' => 'Area Remen Coffee di SMK Negeri 1 Bantul',
            ],
        ];
    }

    /**
     * Salin satu foto dari public/ ke disk publik, lalu kembalikan path-nya.
     *
     * Salinan lama ditulis ulang kalau berkas aslinya sudah berubah, contoh
     * setelah foto ditekan ulang di repository. Tanpa ini, salinan pertama
     * yang pernah dibuat akan selamanya dipakai: folder storage tidak ikut
     * di-version-control (storage/app/public/.gitignore mengabaikan
     * semuanya), jadi './storage' yang sudah ada di tiap server tidak pernah
     * ikut berubah saat repo diperbarui, dan pengoptimalan di public/ tidak
     * akan sampai ke sana.
     *
     * Aman ditimpa: nama berkas di sini tetap, sedangkan foto yang diunggah
     * staf lewat admin selalu bernama acak — `UploadedFile::store()` memberi
     * nama hash, bukan nama asli berkas. Jadi nama tetap di bawah tidak
     * pernah menabrak unggahan admin, dan menyegarkan salinannya tidak pernah
     * membuang pilihan staf. Baris datanya sendiri tetap dijaga
     * firstOrCreate(), jadi deskripsi hasil editan admin tidak tertimpa.
     *
     * Berkas aslinya yang hilang menghasilkan null, bukan path yang menebak
     * nama: kolom image yang menunjuk berkas tak ada akan membuat halaman
     * publik menampilkan gambar rusak, sementara null memakai placeholder.
     */
    private function importImage(string $source, string $filename): ?string
    {
        $origin = public_path($source);

        if (! is_file($origin)) {
            return null;
        }

        $disk = Storage::disk('public');

        $path = self::IMAGE_DIRECTORY.'/'.$filename;

        // Bandingkan ukuran, bukan isi. Hashing berarti membaca ulang file
        // multi-megabyte hanya untuk memutuskan hal yang sudah jelas dari
        // panjangnya.
        if ($disk->exists($path) && $disk->size($path) === (int) filesize($origin)) {
            return $path;
        }

        $disk->put($path, File::get($origin));

        return $path;
    }
}
