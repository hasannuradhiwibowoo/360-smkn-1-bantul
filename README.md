# Tur Virtual 360° — SMK Negeri 1 Bantul

Website tur virtual 360° SMK Negeri 1 Bantul. Pengunjung dapat menjelajahi 60 ruangan di 2 lantai sekolah langsung dari browser tanpa aplikasi — dari gerbang utama, lobby, kelas, laboratorium, perpustakaan, ruang jahit, TEFA, hingga taman. Situs dibangun dengan Laravel 13 + Blade + Tailwind CSS v4 + Vite, pengalaman panorama memakai Pannellum, dan seluruh konten bersifat statis (tanpa database, tanpa panel admin).

Live: https://360.skansaba.dev

## Daftar Isi

- [Fitur](#fitur)
- [Tangkapan Layar](#tangkapan-layar)
- [Tech Stack](#tech-stack)
- [Cara Menjalankan](#cara-menjalankan)
- [Struktur Proyek](#struktur-proyek)
- [Konten & Konfigurasi](#konten--konfigurasi)
- [Rute & Tautan Langsung](#rute--tautan-langsung)
- [Pengujian & CI](#pengujian--ci)

## Fitur

- **Beranda** — video hero, pengantar singkat, galeri pratinjau ruangan asli sekolah, cara menjelajah, dan tanya jawab.
- **Tur 360°** — panorama interaktif 60 ruangan di 2 lantai dengan hotspot navigasi antar-ruangan.
- **Minimap** — denah sekolah yang otomatis berpindah lantai, selalu memusatkan ulang posisi pengunjung setiap pindah ruangan, bisa digeser dan di-zoom.
- **Cari Rute** — pilih titik awal dan tujuan, lalu tampilkan jalur hijau di minimap beserta langkah navigasi per ruangan.
- **Bagikan lokasi** — tombol berbagi menyalin tautan langsung ke ruangan yang sedang dilihat.
- **Responsif** — layout menyesuaikan ponsel (minimap menempel kanan bawah, panel keterangan di bawah) dan desktop.
- **Tanpa database** — session, cache, dan queue memakai berkas/sync; seluruh konten dari `config/school.php`.

## Tangkapan Layar

Gambar berada di folder `screenshoot-readme/`:

| Berkas | Isi |
|---|---|
| `screenshoot-readme/beranda.png` | Beranda — hero dengan judul dan tombol |
| `screenshoot-readme/tur-360.png` | Tur 360° — panorama Gerbang Utama + minimap |
| `screenshoot-readme/rute.png` | Panel Cari Rute + garis rute di minimap |
| `screenshoot-readme/mobile-beranda.jpeg` | Beranda versi ponsel |
| `screenshoot-readme/mobile-tur.jpeg` | Tur 360° versi ponsel (minimap kanan bawah) |
| `screenshoot-readme/mobile-rute.jpeg` | Cari Rute versi ponsel (panel di bawah) |

### Beranda

![Beranda](screenshoot-readme/beranda.png)

### Tur 360°

![Tur 360°](screenshoot-readme/tur-360.png)

### Cari Rute

![Cari Rute](screenshoot-readme/rute.png)

### Tampilan Ponsel

<img src="screenshoot-readme/mobile-beranda.jpeg" width="280" alt="Beranda ponsel">
<img src="screenshoot-readme/mobile-tur.jpeg" width="280" alt="Tur 360° ponsel">
<img src="screenshoot-readme/mobile-rute.jpeg" width="280" alt="Cari Rute ponsel">

## Tech Stack

**Backend**
- PHP 8.5 (requirement `^8.3`), Laravel 13
- `laravel/tinker`
- Tanpa DB saat runtime: `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`

**Frontend**
- Vite 8 + `laravel-vite-plugin`
- Tailwind CSS v4 (`@tailwindcss/vite`)
- JavaScript vanilla (tanpa framework), `lenis` untuk smooth scroll
- Pannellum (vendor lokal `public/vendor/pannellum`) untuk viewer 360°

**Pengujian & tooling (dev)**
- PHPUnit 12, Mockery, Faker, Collision
- Pint (format), Pail (log), Laravel Boost

## Cara Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
npm run build
php artisan serve
```

Buka `http://localhost:8000`. Tidak perlu `php artisan migrate` — aplikasi tidak memakai database.

```bash
composer run dev    # serve + vite + queue + pail sekaligus
php artisan test    # menjalankan test suite
```

## Struktur Proyek

```
app/
├── Http/Controllers/Public/
│   ├── HomeController.php       # beranda + school-map
│   └── SitemapController.php    # sitemap.xml + robots.txt
├── Http/Middleware/
│   ├── CachePublicPage.php      # cache halaman publik (sebelum session)
│   └── SecurityHeaders.php      # header keamanan dasar
└── Providers/AppServiceProvider.php

config/school.php     # identitas, kontak, media sosial, hero

resources/
├── css/app.css
├── js/
│   ├── app.js        # navbar scroll, scroll-reveal, hero video, Lenis
│   └── utils.js
└── views/
    ├── layouts/app.blade.php
    ├── components/   # navbar, footer, button, icon
    ├── pages/        # home, school-map
    ├── seo/          # sitemap
    └── errors/       # 403, 404, 419, 500

public/
├── images/           # denah lantai 1 & 2, hero fallback, og image
├── panoramas/
│   ├── optimized/    # 60 panorama 360° resolusi penuh
│   └── preview/      # 60 thumbnail
├── video/            # video hero
└── vendor/pannellum/ # library viewer

routes/web.php        # /, /school-map, /sitemap.xml, /robots.txt
.github/workflows/validate.yml
```

## Konten & Konfigurasi

Seluruh konten statis berada di `config/school.php`:

| Key | Dipakai untuk |
|---|---|
| `identity` | Nama sekolah + logo |
| `contact` | Telepon, email, alamat, peta, WhatsApp |
| `socials` | Ikon media sosial di footer |
| `hero` | Video hero beranda + gambar fallback |

Data ruangan tur (judul, panorama, hotspot, koordinat lantai) berada langsung di `resources/views/pages/school-map.blade.php`.

## Rute & Tautan Langsung

| Rute | Halaman |
|---|---|
| `/` | Beranda |
| `/school-map` | Tur 360° |
| `/sitemap.xml` | Sitemap |
| `/robots.txt` | Robots |

Parameter tautan langsung:

- `?lokasi=<sceneId>` — buka tur langsung di ruangan tertentu.
- `?rute=1` — buka tur sekaligus membuka panel Cari Rute.

## Pengujian & CI

```bash
php artisan test     # 10 test: halaman publik, cache, sitemap/robots
vendor/bin/pint      # format kode
```

GitHub Actions (`.github/workflows/validate.yml`) menjalankan `npm ci` dan `npm run build` pada setiap push ke `main`, lalu memastikan `public/build/manifest.json` terbentuk.