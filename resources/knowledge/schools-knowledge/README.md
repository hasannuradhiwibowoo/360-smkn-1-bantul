---
title: Knowledge Base SMKN 1 Bantul
source: https://smkn1bantul.sch.id
retrieved: 2026-09-25
category: manifest
tags: [manifest, chatbot, knowledge-base, smkn1bantul]
---

# Knowledge Base SMKN 1 Bantul

Kumpulan dokumen `.md` tentang SMK Negeri 1 Bantul untuk keperluan chatbot
asisten website sekolah. Seluruh isi bersumber dari website resmi
`https://smkn1bantul.sch.id` (dan data struktur organisasi dari pihak sekolah).

## Cara Pakai untuk Chatbot

1. **Chunking** — setiap heading `##` adalah satu unit fakta mandiri. Potong
   per heading, jangan per paragraf.
2. **Sitasi** — field `source` di frontmatter setiap file berisi URL asal.
   Sertakan saat chatbot menjawab jika memungkinkan.
3. **Kategori** — filter dengan `category`: `profil`, `akademik`, `informasi`,
   `faq`.
4. **Fallback** — jika pertanyaan tidak ada di knowledge base (mis. jam buka,
   nama guru tertentu), arahkan ke hotline `+62 851-2260-3820`.

## Struktur

```text
schools-knowledge/
├── README.md                       # file ini
├── profil/                         # 6 file — identitas & profil sekolah
│   ├── identitas-sekolah.md
│   ├── sejarah.md
│   ├── visi-misi.md
│   ├── struktur-organisasi.md
│   ├── sarana-prasarana.md
│   └── teaching-factory.md
├── akademik/                       # 10 file — jurusan, ekskul, organisasi
│   ├── program-keahlian.md
│   ├── jurusan-rpl.md
│   ├── jurusan-tkj.md
│   ├── jurusan-dkv.md
│   ├── jurusan-akl.md
│   ├── jurusan-perbankan-syariah.md
│   ├── jurusan-mplb.md
│   ├── jurusan-pemasaran.md
│   ├── ekstrakurikuler.md
│   └── organisasi-siswa.md
├── informasi/                      # 19 file — berita, prestasi, download, SPMB
│   ├── prestasi.md
│   ├── download.md
│   ├── spmb.md
│   └── berita/
│       ├── _index.md
│       └── 15 artikel
└── faq/
    └── faq.md                      # Q&A siap-pakai
```

## Aturan Data
- **Sapaan:** jika user mengucapkan salam, maka balas salam tersebut dengan sopan dan formal. Jangan menambahkan informasi apapun.
- **Sumber tunggal:** hanya website resmi sekolah. Data dari Wikipedia atau
  situs pihak ketiga tidak dipakai.
- **Konflik data:** jika ada perbedaan antar halaman, halaman profil resmi
  menang. Contoh: tahun berdiri mengikuti halaman Sejarah (1968), bukan versi
  lain (1967).
- **Tidak tersedia:** informasi yang tidak ada di website (jam buka, direktori
  guru, jumlah siswa) ditandai eksplisit sebagai "tidak dipublikasikan" —
  tidak dikarang.

## Tanggal Pengambilan

Semua file diambil pada **2026-09-25**. Isi berita dan prestasi dapat berubah;
perbarui berkala dengan menyalin ulang dari website.
