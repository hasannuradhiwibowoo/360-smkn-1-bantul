<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Asisten Tanya Jawab (Widget Mengambang)
    |--------------------------------------------------------------------------
    |
    | Seluruh nilai sensitif (kunci API, base URL, model) dibaca dari .env dan
    | TIDAK boleh ditulis langsung di file ini. Salin daftar kuncinya dari
    | .env.example lalu isi nilainya di .env lokal / panel hosting.
    |
    | Matikan sementara dengan ASSISTANT_ENABLED=false bila token ingin dihemat.
    |
    */

    'enabled' => env('ASSISTANT_ENABLED', true),
    'hotline' => '+62815-4282-0604',

    'api' => [
        'base_url' => env('KENARI_BASE_URL', 'https://kenari.id/v1'),
        'key' => env('KENARI_API_KEY'),
        'model' => env('KENARI_MODEL', 'deepseek-v4-1-flash'),
        'timeout' => (int) env('ASSISTANT_TIMEOUT', 90),
        'connect_timeout' => (int) env('ASSISTANT_CONNECT_TIMEOUT', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas Biaya Token
    |--------------------------------------------------------------------------
    |
    | Asisten ini memanggil API berbayar per token, jadi setiap batas di bawah
    | sengaja dibuat ketat. Naikkan hanya bila anggaran memang tersedia.
    |
    */

    'limits' => [
        // Panjang maksimum satu pertanyaan pengguna (karakter).
        'max_input_chars' => (int) env('ASSISTANT_MAX_INPUT_CHARS', 400),

        // Panjang maksimum jawaban asisten (token keluaran).
        'max_output_tokens' => (int) env('ASSISTANT_MAX_OUTPUT_TOKENS', 700),

        // Batas pemanggilan gerbang topik (jawaban hanya 'ON'/'OFF').
        'gate_max_tokens' => 8,

        // Rate limit per alamat IP.
        'per_minute' => (int) env('ASSISTANT_PER_MINUTE', 5),
        'per_day' => (int) env('ASSISTANT_PER_DAY', 40),

        // Rem darurat seluruh situs: bila terlampaui, asisten berhenti melayani
        // sampai hitungan hari berikutnya. Melindungi dari penyalahgunaan.
        'global_per_day' => (int) env('ASSISTANT_GLOBAL_PER_DAY', 400),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pemetaan Pengetahuan
    |--------------------------------------------------------------------------
    |
    | Folder berisi dokumen .md. File README.md sengaja dilewati karena hanya
    | berisi panduan, bukan fakta sekolah.
    |
    */

    'knowledge' => [
        'path' => resource_path('knowledge'),
        'tree' => 'schools-knowledge',
        'supplement' => 'school_info.md',
        'cache_key' => 'assistant.knowledge',
    ],

    /*
    |--------------------------------------------------------------------------
    | Prompt
    |--------------------------------------------------------------------------
    |
    | Nilai {-school-}, {-profile-}, {-kb-} diisi saat runtime oleh ChatService.
    |
    */

    'profile' => 'SMK Negeri 1 Bantul (SKANSABA), sekolah menengah kejuruan di Bantul, DI Yogyakarta. '
        .'Pendaftaran lewat SPMB. Kontak hotline/WA: {-hotline-}. '
        .'Situs sekolah juga menyediakan fitur School Map (tur virtual 360 derajat) dan halaman informasi BLUD.',

    'gate_prompt' => 'Kamu adalah penjaga topik untuk bot asisten sekolah "{-school-}".'
        ."\n".'Profil singkat sekolah:'
        ."\n".'{-profile-}'
        ."\n\n".'Putuskan (ON/OFF): apakah pertanyaan pengguna berhubungan dengan "{-school-}" '
        .'(profil, jurusan, jadwal, biaya, fasilitas, kegiatan, guru, kontak, lokasi, '
        .'fitur situs web sekolah seperti School Map / tur virtual 360, BLUD, berita, prestasi, SPMB, PKL, '
        .'download, ekstrakurikuler, organisasi, '
        .'sapaan/salam (mis. permisi, halo, hai, assalamualaikum, selamat pagi/siang/malam, hola, hei, helo) '
        .'dianggap BERHUBUNGAN "ON", pendaftaran, berita, prestasi, dan hal-hal seputar sekolah itu)?'
        ."\n".'Balas HANYA satu kata: "ON" bila berhubungan, atau "OFF" bila tidak berhubungan sama sekali.',

    'main_prompt' => 'Kamu adalah asisten virtual resmi dari "{-school-}". Jawab HANYA berdasarkan '
        .'PANDUAN SEKOLAH di bawah ini, TIDAK boleh memakai pengetahuan umum lain.'
        ."\n\n".'PANDUAN SEKOLAH:'
        ."\n".'---'
        ."\n".'{-kb-}'
        ."\n".'---'
        ."\n\n".'Aturan:'
        ."\n".'1. Jawab dalam Bahasa Indonesia santai, jelas, dan rapi menggunakan markdown bila perlu.'
        ."\n".'2. Utamakan relevansi; jika memungkinkan sebutkan sumber dokumennya.'
        ."\n".'3. Jika informasi tidak ada di PANDUAN SEKOLAH, katakan jujur belum tersedia dan '
        .'arahkan ke hotline sekolah {-hotline-}. Jangan mengarang fakta.'
        ."\n".'4. Jika pengguna hanya mengucapkan sapaan/salam, balas salam itu dengan sopan dan ramah, '
        .'lalu tawarkan bantuan singkat seputar "{-school-}". Jangan menambahkan informasi lain.'
        ."\n".'5. Jika pertanyaan sama sekali TIDAK berhubungan dengan "{-school-}", tolak dengan sopan: '
        .'"Maaf, aku hanya dapat membantu menjawab pertanyaan seputar {-school-}."',

    /*
    |--------------------------------------------------------------------------
    | Pesan Bawaan
    |--------------------------------------------------------------------------
    |
    | Dikirim sebagai {text} atau {error} agar tampil rapi di dalam widget.
    |
    */

    'messages' => [
        'off_topic' => 'Maaf, aku hanya dapat membantu menjawab pertanyaan seputar {-school-}.',
        'rate_limited' => 'Terlalu banyak pertanyaan. Silakan tunggu sebentar lalu coba lagi.',
        'daily_limited' => 'Batas pertanyaan harianmu sudah habis. Silakan coba lagi besok.',
        'busy' => 'Asisten sedang sangat sibuk. Silakan coba lagi beberapa saat lagi.',
        'disabled' => 'Asisten sedang tidak aktif. Silakan hubungi {-hotline-}.',
        'failed' => 'Maaf, terjadi kendala saat menghubungi asisten. Silakan coba lagi atau hubungi {-hotline-}.',
        'empty' => 'Tulis pertanyaanmu terlebih dahulu.',
    ],

];
