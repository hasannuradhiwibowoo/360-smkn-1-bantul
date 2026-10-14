<?php

namespace Database\Seeders;

use App\Models\PklPartner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Dudi PKL untuk halaman /informasi/pkl.
 *
 * Datanya berasal dari dokumen "List DUDI PKL RPL": nama, kategori, alamat,
 * pimpinan, dan deskripsi singkat. Karena belum ada logo resmi, tiap dudi
 * memakai gambar dummy berupa monogram inisial dari public/gambar/pkl/.
 *
 * Gambar disalin ke disk publik, bukan dipindah: berkas aslinya tetap ada di
 * public/gambar/pkl/ supaya seeder bisa dijalankan ulang kapan saja.
 */
class PklPartnerSeeder extends Seeder
{
    /**
     * Folder salinan gambar di dalam disk publik. Harus sama dengan folder
     * upload yang dideklarasikan PklPartnerController, supaya gambar hasil
     * seeder dan unggahan admin bercampur di satu tempat.
     */
    private const IMAGE_DIRECTORY = 'pkl';

    public function run(): void
    {
        foreach ($this->partners() as $index => $partner) {
            PklPartner::query()->firstOrCreate(
                ['name' => $partner['name']],
                [
                    'category' => $partner['category'],
                    'address' => $partner['address'],
                    'leader' => $partner['leader'],
                    'website' => $partner['website'],
                    'description' => $partner['description'],
                    'image' => $this->importImage($partner['image']),
                    'image_alt' => $partner['image_alt'],
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    /**
     * @return list<array{name: string, category: string, address: string, leader: string|null, website: string|null, description: string, image: string, image_alt: string}>
     */
    private function partners(): array
    {
        return [
            [
                'name' => 'PT Diginet Media',
                'category' => 'PT',
                'address' => 'Jalan Ring Road Utara, Tegal Mraen, Sendangadi, Kec. Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55285',
                'leader' => 'Slamet Santoso, S.Kom',
                'website' => null,
                'description' => 'Penyedia layanan internet (ISP) dan solusi jaringan/TI di Mlati, Sleman, untuk kebutuhan koneksi dan infrastruktur bisnis maupun instansi.',
                'image' => 'pkl-01.svg',
                'image_alt' => 'Ilustrasi PT Diginet Media',
            ],
            [
                'name' => 'PT Gamatechno Indonesia',
                'category' => 'PT',
                'address' => 'UGM Science Techno Park, Jl. Purwomartani, Kalasan, Sleman, Daerah Istimewa Yogyakarta 55571',
                'leader' => null,
                'website' => null,
                'description' => 'Perusahaan solusi dan konsultan TI di Yogyakarta yang mengembangkan ERP, smart government, dan transformasi digital; bagian Gama Multi Group (UGM).',
                'image' => 'pkl-02.svg',
                'image_alt' => 'Ilustrasi PT Gamatechno Indonesia',
            ],
            [
                'name' => 'PT Kita Kasih',
                'category' => 'PT',
                'address' => 'Jl. Manding Imogiri, Ponggok I, Sumberagung, Kec. Jetis, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55781',
                'leader' => 'Yusup Andi Praesthi, A.Md.Kom.',
                'website' => null,
                'description' => 'Perusahaan mitra PKL yang berlokasi di Sumberagung, Jetis, Kabupaten Bantul, Daerah Istimewa Yogyakarta.',
                'image' => 'pkl-03.svg',
                'image_alt' => 'Ilustrasi PT Kita Kasih',
            ],
            [
                'name' => 'Lembaga Sistem Informasi - Universitas Muhammadiyah Yogyakarta',
                'category' => 'Lembaga Pendidikan',
                'address' => 'Jl. Brawijaya, Geblagan, Tamantirto, Kec. Kasihan, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55183',
                'leader' => 'Barda Hartana, A.Md',
                'website' => null,
                'description' => 'Unit kerja Universitas Muhammadiyah Yogyakarta yang mengelola pengembangan dan layanan sistem informasi kampus bagi dosen, mahasiswa, dan unit kerja.',
                'image' => 'pkl-04.svg',
                'image_alt' => 'Ilustrasi Lembaga Sistem Informasi Universitas Muhammadiyah Yogyakarta',
            ],
            [
                'name' => 'PT Global Intermedia Nusantara',
                'category' => 'PT',
                'address' => 'Jl. Taman Siswa No.125, Wirogunan, Kec. Mergangsan, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55151',
                'leader' => 'Ir Eko Sutrisno, ST., M.Cs, IPU',
                'website' => null,
                'description' => 'Perusahaan solusi digital di Yogyakarta yang mengembangkan aplikasi web/mobile, termasuk sistem informasi keuangan daerah (SIMDA) untuk pemerintah daerah.',
                'image' => 'pkl-05.svg',
                'image_alt' => 'Ilustrasi PT Global Intermedia Nusantara',
            ],
            [
                'name' => 'PT Farma Global Teknologi',
                'category' => 'PT',
                'address' => 'Jl. Magelang Km.12, Tridadi, Sleman, Daerah Istimewa Yogyakarta',
                'leader' => 'Agus Susanto',
                'website' => 'https://farmagitechs.co.id/',
                'description' => 'Perusahaan TI bidang kesehatan yang mengembangkan sistem informasi manajemen rumah sakit dan klinik (SIMRS); berbasis di Tridadi, Sleman.',
                'image' => 'pkl-06.svg',
                'image_alt' => 'Ilustrasi PT Farma Global Teknologi',
            ],
            [
                'name' => 'CV Estetika Indonesia',
                'category' => 'CV',
                'address' => 'Jl. Parangtritis Km.9 No.5, Gatak, Timbulharjo, Sewon, Bantul, Daerah Istimewa Yogyakarta',
                'leader' => 'I Gede Kamajaya, S.Kom',
                'website' => null,
                'description' => 'Perusahaan kerajinan dan dekorasi rumah asal Yogyakarta yang memproduksi serta mengekspor produk kriya dengan melibatkan pengrajin di berbagai daerah.',
                'image' => 'pkl-07.svg',
                'image_alt' => 'Ilustrasi CV Estetika Indonesia',
            ],
            [
                'name' => 'PT Intersolusi Cipta Softindo',
                'category' => 'PT',
                'address' => 'Jl. Kompleks myRoom near UMY, Jl. Patriot Bangsa No.88, Tamantirto, Kasihan, Bantul, Daerah Istimewa Yogyakarta',
                'leader' => 'Syahli Lilipali',
                'website' => null,
                'description' => 'Pengembang perangkat lunak bidang kesehatan yang membuat sistem informasi rumah sakit dan klinik; berbasis di Kasihan, Bantul.',
                'image' => 'pkl-08.svg',
                'image_alt' => 'Ilustrasi PT Intersolusi Cipta Softindo',
            ],
            [
                'name' => 'PT Indo Techno Medic',
                'category' => 'PT',
                'address' => 'Jl. Menayu Lor, Tirtonirmolo, Kec. Kasihan, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55184',
                'leader' => 'Akha Diar',
                'website' => null,
                'description' => 'Pengembang aplikasi web dan Android, khususnya sistem informasi layanan kesehatan untuk rumah sakit dan instansi pemerintah; berbasis di Kasihan, Bantul.',
                'image' => 'pkl-09.svg',
                'image_alt' => 'Ilustrasi PT Indo Techno Medic',
            ],
            [
                'name' => 'PT Lumut Karya Sejahtera',
                'category' => 'PT',
                'address' => 'Jl. Bantul Km.8,5, Pendowoharjo, Kec. Sewon, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55186',
                'leader' => 'Eko Wahyu Wibowo, S.Kom',
                'website' => null,
                'description' => 'Software house di Yogyakarta yang mengembangkan aplikasi web, mobile, sistem informasi, dan solusi IoT untuk digitalisasi proses bisnis.',
                'image' => 'pkl-10.svg',
                'image_alt' => 'Ilustrasi PT Lumut Karya Sejahtera',
            ],
            [
                'name' => 'Jogja Drumband',
                'category' => 'Perusahaan',
                'address' => 'Jl. Manding Imogiri, Sabdodadi, Bantul, Daerah Istimewa Yogyakarta',
                'leader' => 'Mabrur Roh Bintang Jaya, S.Kom, M.Kom',
                'website' => null,
                'description' => 'Produsen dan penjual perlengkapan drumband serta marching band di Bantul yang melayani kebutuhan sekolah dan instansi.',
                'image' => 'pkl-11.svg',
                'image_alt' => 'Ilustrasi Jogja Drumband',
            ],
            [
                'name' => 'CV Creativemu',
                'category' => 'CV',
                'address' => 'Perum Griya Kencana Permai Blok C4 No.1, Argorejo, Kec. Sedayu, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55752',
                'leader' => null,
                'website' => null,
                'description' => 'Lembaga pelatihan digital marketing dan pengembangan perangkat lunak (Creativemu Academy) yang berbasis di Bantul, Yogyakarta.',
                'image' => 'pkl-12.svg',
                'image_alt' => 'Ilustrasi CV Creativemu',
            ],
            [
                'name' => 'CV Andi Global Soft',
                'category' => 'CV',
                'address' => 'Jl. Beo No.38-40, Mrican, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281',
                'leader' => 'Arif Alfian Wibisono, S.Sn',
                'website' => null,
                'description' => 'Pengembang perangkat lunak web, mobile, desktop, dan IoT untuk sektor pendidikan dan bisnis; berbasis di Yogyakarta.',
                'image' => 'pkl-13.svg',
                'image_alt' => 'Ilustrasi CV Andi Global Soft',
            ],
            [
                'name' => 'CV Sinergi Telematika',
                'category' => 'CV',
                'address' => 'Kaliajir Lor, RT 07/RW 13, Kalitirto, Kec. Berbah, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55573',
                'leader' => null,
                'website' => null,
                'description' => 'Perusahaan mitra PKL di bidang telematika dan teknologi informasi yang berlokasi di Berbah, Sleman, Daerah Istimewa Yogyakarta.',
                'image' => 'pkl-14.svg',
                'image_alt' => 'Ilustrasi CV Sinergi Telematika',
            ],
            [
                'name' => 'Bank Pasar Bantul',
                'category' => 'Perbankan',
                'address' => 'Kompleks Pasar Bantul, Kurahan, Kec. Bantul, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55711',
                'leader' => null,
                'website' => null,
                'description' => 'Bank Perekonomian Rakyat (BPR) milik Pemerintah Kabupaten Bantul yang melayani simpanan dan kredit, terutama bagi pelaku UMKM.',
                'image' => 'pkl-15.svg',
                'image_alt' => 'Ilustrasi Bank Pasar Bantul',
            ],
            [
                'name' => 'CV Bursa Media Group',
                'category' => 'CV',
                'address' => 'Jl. Dayu Baru No.31, Tambakan, Sinduharjo, Kec. Ngaglik, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55581',
                'leader' => null,
                'website' => null,
                'description' => 'Perusahaan penyewaan perangkat TI seperti laptop, komputer, proyektor, printer, dan layar LED untuk acara dan instansi; berbasis di Sleman.',
                'image' => 'pkl-16.svg',
                'image_alt' => 'Ilustrasi CV Bursa Media Group',
            ],
            [
                'name' => 'PT Global Prima Utama (UIINET)',
                'category' => 'PT',
                'address' => 'Jl. Cik Di Tiro No.1, Terban, Kec. Gondokusuman, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55223',
                'leader' => null,
                'website' => null,
                'description' => 'Penyedia layanan internet (ISP) dan jaringan di Yogyakarta dengan merek UIINET, melayani kebutuhan perumahan, bisnis, dan instansi.',
                'image' => 'pkl-17.svg',
                'image_alt' => 'Ilustrasi PT Global Prima Utama UIINET',
            ],
            [
                'name' => 'ESODA (Era Solusi Data)',
                'category' => 'Perusahaan',
                'address' => 'Jl. Ahmad Wahid No.172 B, Banguntapan, Bantul, Daerah Istimewa Yogyakarta',
                'leader' => null,
                'website' => null,
                'description' => 'Software house dan integrator sistem yang mengembangkan perangkat lunak enterprise, aplikasi web/mobile, dan konsultasi TI; berbasis di Bantul.',
                'image' => 'pkl-18.svg',
                'image_alt' => 'Ilustrasi ESODA Era Solusi Data',
            ],
            [
                'name' => 'PT Global Eushanosoft',
                'category' => 'PT',
                'address' => 'Jl. Gedong Kuning No.202G, Rejowinangun, Kotagede, Yogyakarta, Daerah Istimewa Yogyakarta',
                'leader' => null,
                'website' => null,
                'description' => 'Pengembang perangkat lunak dan konsultan TI yang membuat aplikasi bisnis seperti akuntansi, inventori, POS, dan sistem klinik; berbasis di Yogyakarta.',
                'image' => 'pkl-19.svg',
                'image_alt' => 'Ilustrasi PT Global Eushanosoft',
            ],
            [
                'name' => 'PT Lauwba Techno Indonesia',
                'category' => 'PT',
                'address' => 'Jl. Taman Kenari No.A3, Kledokan, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281',
                'leader' => null,
                'website' => null,
                'description' => 'Konsultan TI di bidang pengembangan perangkat lunak, pelatihan TI, dan digital marketing untuk pemerintah, sekolah, dan pelaku bisnis.',
                'image' => 'pkl-20.svg',
                'image_alt' => 'Ilustrasi PT Lauwba Techno Indonesia',
            ],
            [
                'name' => 'Dinas Kominfo Gunungkidul',
                'category' => 'Instansi Pemerintah',
                'address' => 'Purbosari, Alun-Alun, Wonosari, Kabupaten Gunungkidul, Daerah Istimewa Yogyakarta 55851',
                'leader' => null,
                'website' => null,
                'description' => 'Dinas Komunikasi dan Informatika Kabupaten Gunungkidul yang menangani urusan komunikasi, informasi, dan teknologi informasi pemerintah daerah.',
                'image' => 'pkl-21.svg',
                'image_alt' => 'Ilustrasi Dinas Kominfo Gunungkidul',
            ],
            [
                'name' => 'CV Inolabs Indonesia',
                'category' => 'CV',
                'address' => 'Jl. Pertapaan, Manggisan, Baturetno, Banguntapan, Bantul, Daerah Istimewa Yogyakarta 55197',
                'leader' => null,
                'website' => null,
                'description' => 'Pengembang perangkat lunak web dan sistem informasi, khususnya manajemen apotek, klinik, dan rumah sakit; berbasis di Yogyakarta.',
                'image' => 'pkl-22.svg',
                'image_alt' => 'Ilustrasi CV Inolabs Indonesia',
            ],
            [
                'name' => 'Dinas Kominfo Yogyakarta',
                'category' => 'Instansi Pemerintah',
                'address' => 'Jl. Brigjen Katamso, Keparakan, Kec. Mergangsan, Yogyakarta, Daerah Istimewa Yogyakarta',
                'leader' => null,
                'website' => null,
                'description' => 'Dinas Komunikasi Informatika dan Persandian Kota Yogyakarta yang menangani bidang komunikasi, informasi, dan keamanan siber Pemkot.',
                'image' => 'pkl-23.svg',
                'image_alt' => 'Ilustrasi Dinas Kominfo Yogyakarta',
            ],
            [
                'name' => 'PT Eduwork.id',
                'category' => 'PT',
                'address' => 'Jl. Ringroad Utara No.24, Yogyakarta, Daerah Istimewa Yogyakarta',
                'leader' => null,
                'website' => null,
                'description' => 'Penyedia platform pembelajaran online dan pendampingan karier yang menyelenggarakan bootcamp serta program magang dengan perusahaan mitra.',
                'image' => 'pkl-24.svg',
                'image_alt' => 'Ilustrasi PT Eduwork.id',
            ],
        ];
    }

    /**
     * Salin satu gambar dummy dari public/ ke disk publik, lalu kembalikan
     * path-nya. Berkas asli yang hilang menghasilkan null supaya halaman
     * publik memakai placeholder, bukan gambar rusak.
     */
    private function importImage(string $filename): ?string
    {
        $origin = public_path('gambar/pkl/'.$filename);

        if (! is_file($origin)) {
            return null;
        }

        $disk = Storage::disk('public');

        $path = self::IMAGE_DIRECTORY.'/'.$filename;

        // Bandingkan ukuran, bukan isi: cukup untuk memutuskan gambar dummy
        // yang ukurannya tetap perlu disegarkan atau tidak.
        if ($disk->exists($path) && $disk->size($path) === (int) filesize($origin)) {
            return $path;
        }

        $disk->put($path, File::get($origin));

        return $path;
    }
}
