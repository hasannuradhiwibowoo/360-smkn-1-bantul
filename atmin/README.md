# SMK Negeri 1 Bantul — Website Profil Resmi (SMKN 1 Bantul)

Website publik modern, responsif, interaktif + admin dashboard (prototype lokal).
Dibangun dengan **HTML5 + CSS3 + JavaScript modern (vanilla)** sesuai spesifikasi PHASE 1–15:
ringan untuk HP low-end, tanpa dependency berat, mudah dimigrasi ke Next.js + Laravel.

## Cara Menjalankan

```bash
# dari root project
python3 -m http.server 8000
# buka:
http://localhost:8000/index.html
# admin:
http://localhost:8000/admin/login.html
```

> Jangan buka via `file://` untuk fetch `data/*.json` — gunakan http server di atas.
> Jika tetap dibuka via file://, aplikasi otomatis fallback ke localStorage seed.

## Login Admin (Development / Prototype Lokal)

- Username: `halo antek-antek asing`
- Password: `admin123654`

Kredensial **tidak ditampilkan** di halaman publik. Setelah login → `/admin/dashboard.html`.
Belum login → otomatis redirect ke `/admin/login.html`. Ada tombol Logout.

> PRODUCTION WAJIB: backend auth (Laravel Sanctum), password hashing, JWT/session,
> env variables, MySQL, Laravel Storage, HTTPS, rate-limit. Jangan simpan plaintext.

## Struktur

```
index.html, pages/, admin/, css/, js/, services/, data/, assets/
```

- `services/newsService.js`, `achievementService.js`, `partnerService.js`, `authService.js`,
  `siteService.js` (sejarah/visi/join), `collections.js` (`orgService`, `facilityService`,
  `tefaService`, `programService`, `teacherService`, `extraService`, `studentOrgService`,
  `downloadService`, `spmbService`) adalah **abstraksi API**. Hari ini memakai localStorage + `data/*.json` seed.
  Besok ganti isi service dengan `fetch('/api/...')` tanpa mengubah UI.
  Endpoint: `GET /api/news, /api/achievements?search=&year=&level=, /api/study-programs/{slug},
  /api/teachers, /api/facilities, /api/partners, /api/extracurriculars, /api/organizations,
  /api/downloads, /api/spmb` (query search/filter + pagination).
- `js/layout.js` = header/footer reusable (single source).
- `js/programDetail.js` = render 7 halaman program dari `programService` (single source).
  Relasi: program → guru (`teacherService`), kurikulum X/XI/XII, fasilitas, mitra/tefa, prestasi.
- Admin: `admin/` kini mencakup Dashboard, Profil (sejarah, visi-misi, struktur `parentId`,
  sarana, teaching-factory), Informasi (berita + status publish, prestasi + filter lengkap,
  download tabel No/File/Tanggal/Ukuran, SPMB arsip tahun), Program Keahlian,
  Ekstrakurikuler, Organisasi (arsip periode), Guru & Normada, Join Us, Media Library,
  Settings. Engine generik: `admin/crud.js` (`window.CRUD` per halaman).
- `js/news.js`, `achievements.js`, `partners.js` = render publik.
- `data/news.json`, `achievements.json`, `partners.json` = seed awal.

## Fitur Terverifikasi

- Navbar sticky, dropdown hover+klik+keyboard, hamburger mobile, indikator aktif
- Hero video (autoplay/muted/loop/playsinline) + overlay + fallback image
- Sambutan kepala sekolah (Raharjo, S.IP, M.Pd.)
- Berita: layout 1 besar + 4 kecil, relative time JS, Show More → Informasi
- Prestasi: 3 kartu + overlay hover, tap-friendly di mobile, Show More → Prestasi
- Partner: grid 6/4/2 kolom, object-fit, hover
- Quick nav, footer + school map embed
- 5 profil, 4 informasi (+detail berita dinamis), 7 program, 2 lainnya, Join Us, School Map, Kontak
- Admin CRUD berita/prestasi/partner (tambah/edit/hapus/upload DataURL, tanggal, kategori)
  langsung tampil di publik. Dashboard statistik. Settings reset.
- Responsive 1200/1020/640px, no horizontal overflow, lazy loading, reduced-motion,
  semantic HTML, aria, focus-visible, SEO meta + OG + favicon.

## Migrasi ke Next.js + Laravel (rencana)

- Frontend Next.js: pindahkan `services/*` → `lib/api/*` fetch ke Laravel REST.
- Backend Laravel: `api/berita, prestasi, partners, auth (Sanctum)`, MySQL, Storage upload.
- Three.js School Map: ganti iframe di `pages/school-map.html` dengan canvas 3D.
- GSAP/Lucide: dapat ditambah progresif tanpa rewrite (struktur sudah modular).
