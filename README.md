# SMK Negeri 1 Bantul — Website Resmi (Laravel)

Website profil resmi SMK Negeri 1 Bantul. Dibangun dengan **Laravel 13 + Blade + Tailwind CSS v4 + Vite + MySQL**, dengan JavaScript modern (Alpine.js) untuk interaksi.

## Cara Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://localhost:8000`. Login admin: `http://localhost:8000/login/admin`.

```bash
composer run dev    # serve + vite + queue + pail sekaligus
php artisan test    # menjalankan test suite
```

## Pembagian Data

### Dinamis — dikelola melalui Admin

Hanya tiga jenis konten:

| Menu | Deskripsi |
|---|---|
| **Berita** | Tambah/edit/hapus, gambar, tanggal, kategori, publish |
| **Prestasi** | Tambah/edit/hapus, nama siswa, kelas, program, lomba, juara, tingkat, gambar, tanggal |
| **Download** | Upload/edit/hapus berkas (PDF, DOC, DOCX, XLS, XLSX, ZIP, dll). Berkas SPMB memakai kategori `Berkas SPMB` |

### Statis — source code / folder aset

Seluruh konten berikut **tidak** memiliki halaman admin. Perubahan dilakukan langsung melalui kode:

- **Hero video** → `config/school.php` (`hero`) + `public/video/videopublic.mp4`
- **Sambutan Kepala Sekolah & foto** → `config/school.php` (`greeting`) + `public/gambar/kepalasekolah.jpeg`
- **Sejarah** → `config/school.php` (`history`)
- **Visi & Misi** → `config/school.php` (`vision`, `pillars`)
- **Struktur Organisasi** → `resources/views/pages/profil/struktur-organisasi.blade.php`
- **Program Keahlian (8) + 7 materi** → `config/school.php` (`programs`)
- **Kerja Sama (24 logo)** → `config/school.php` (`partners`) + `public/gambar/kerjasama/`
- **Kontak, Peta, Media Sosial** → `config/school.php` (`contact`, `socials`)
- **Join Us** → `config/school.php` (`join_us`)
- **Ekstrakurikuler (17)** → `config/school.php` (`extracurriculars`)
- **Organisasi Siswa (7)** → `config/school.php` (`organizations`)
- **School Map** → halaman kosong siap dikembangkan (`resources/views/pages/school-map.blade.php`)

## Struktur Utama

```
app/
├── Http/Controllers/
│   ├── Admin/        # Dashboard, Berita, Prestasi, Download
│   └── Public/       # Beranda, Profil, Informasi, Program, Lainnya
├── Models/           # News, Achievement, Download, StudyProgram, User
└── Support/
    ├── SchoolContent.php   # Akses konten statis config/school.php
    └── Admin/ResourceField.php

config/school.php     # Sumber konten statis (sejarah, visi, program, partner, dll)

public/
├── video/            # Video hero sinematik
└── gambar/
    ├── kepalasekolah.jpeg
    └── kerjasama/    # 24 logo mitra

resources/views/
├── components/       # navbar, footer, hero-video, cards, dll
├── pages/            # halaman publik
└── admin/            # panel admin

routes/
├── web.php           # route publik
└── admin.php         # route admin (Berita, Prestasi, Download)
```

## Urutan Beranda

Hero Video → Sambutan Kepala Sekolah → Berita Terbaru → Prestasi Terbaru → Kerja Sama (24 logo + media sosial) → Footer (Kontak + Peta Sekolah).

## Catatan

- Navbar: Beranda, Join Us, School Map, Profil Sekolah, Informasi, Program Keahlian, Lainnya. Tidak ada SPMP/SPMB sebagai item navbar; SPMB diakses melalui **Informasi → Berkas SPMB**.
- Navbar sticky saat scroll dengan transisi tinggi yang halus.
- Program Keahlian berjumlah 8: Akuntansi, Layanan Perbankan Syariah, Manajemen Perkantoran, Bisnis Digital, Bisnis Ritel, Rekayasa Perangkat Lunak, Teknik Komputer dan Jaringan, Desain Komunikasi Visual.
- Materi program keahlian bersifat statis di `config/school.php`, bukan CRUD admin.
