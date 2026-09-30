<?php

namespace App\Support\Admin;

/**
 * Daftar nama ikon yang sah untuk field bertipe `icon`.
 *
 * Ikon di kartu halaman publik ditulis sebagai kelas Font Awesome yang
 * dirangkai langsung dari nilai kolom, misalnya
 * `fa-solid fa-{{ $org['icon'] }}`. Karena itu nama yang salah ketik tidak
 * memicu error apa pun — ikonnya hanya menghilang tanpa pesan, dan staf
 * tidak punya cara tahu bahwa ada yang keliru.
 *
 * Daftar ini dipakai dua kali:
 *
 *   1. `ResourceField` bertipe `icon` menampilkannya sebagai pilihan, jadi
 *      staf memilih dari nama yang pasti benar.
 *   2. `IconSet::isValid()` dipakai sebagai aturan validasi server, sehingga
 *      nama lama yang sudah tersimpan tetap diperiksa saat disimpan ulang.
 *
 * Nama diambil dari koleksi "solid" Font Awesome 6 Free. Semuanya gaya
 * solid, jadi view publik tidak perlu menambahkan `fa-regular`/`fa-brands`.
 */
class IconSet
{
    /**
     * Kelompok nama ikon, diurutkan agar mudah dipindai staf.
     *
     * @var array<string, list<string>>
     */
    public const GROUPS = [
        'Umum' => [
            'circle', 'star', 'heart', 'check', 'check-circle', 'circle-xmark',
            'info', 'question', 'triangle-exclamation', 'shield',
            'wand-magic-sparkles', 'lightbulb', 'thumbtack', 'flag',
            'award', 'trophy', 'medal',
        ],
        'Pendidikan' => [
            'school', 'graduation-cap', 'book', 'book-open', 'book-reader',
            'pen', 'pen-nib', 'pencil', 'file-signature', 'chalkboard',
            'chalkboard-user', 'user-graduate', 'certificate', 'id-card-clip',
            'microscope', 'flask', 'atom', 'language', 'scroll',
        ],
        'Teknologi' => [
            'code', 'laptop-code', 'microchip', 'network-wired', 'server',
            'database', 'cloud', 'wifi', 'mobile-screen', 'desktop',
            'robot', 'gears', 'screwdriver-wrench', 'plug', 'print',
        ],
        'Bisnis & Keuangan' => [
            'briefcase', 'building', 'building-user', 'store', 'shop',
            'calculator', 'coins', 'piggy-bank', 'chart-line', 'chart-pie',
            'money-bill', 'hand-holding-dollar', 'scale-balanced',
            'file-invoice', 'box', 'boxes-stacked', 'truck-fast',
        ],
        'Kesehatan' => [
            'heart-pulse', 'stethoscope', 'user-nurse', 'syringe', 'pills',
            'hospital', 'kit-medical', 'leaf', 'seedling',
        ],
        'Organisasi & Sosial' => [
            'users', 'users-gear', 'user-group', 'user-tie', 'handshake',
            'hand-holding-heart', 'people-group', 'sitemap', 'diagram-project',
            'bullhorn', 'comments', 'calendar', 'calendar-check', 'clipboard-list',
            'hands-praying', 'landmark',
        ],
        'Alam, Budaya & Tempat' => [
            'globe', 'earth-americas', 'map', 'map-pin', 'location-dot',
            'mosque', 'church', 'kaaba', 'book-quran', 'campground',
            'tree', 'mountain', 'sun', 'moon', 'palette', 'music', 'camera',
            'utensils', 'mug-hot', 'shirt', 'scissors', 'dumbbell', 'volleyball',
        ],
        'Arah & Navigasi' => [
            'route', 'road', 'compass', 'arrow-right', 'arrow-up',
            'sign-hanging', 'location-arrow', 'clock', 'hourglass', 'rocket',
            'plane', 'bus', 'car',
        ],
    ];

    /**
     * Nama ikon yang disarankan tampil paling atas karena sering dipakai
     * kartu jurusan dan organisasi.
     *
     * @var list<string>
     */
    public const SUGGESTED = [
        'code', 'network-wired', 'chart-line', 'calculator', 'coins',
        'store', 'pen-nib', 'file-signature', 'users', 'sitemap',
        'mosque', 'heart-pulse', 'flag', 'microchip', 'earth-americas',
        'campground', 'route', 'piggy-bank', 'building-user', 'laptop-code',
        'id-card-clip', 'users-gear',
    ];

    /**
     * Semua nama yang sah, sebagai daftar datar.
     *
     * @return list<string>
     */
    public static function names(): array
    {
        return array_values(array_unique(array_merge(
            self::SUGGESTED,
            ...array_values(self::GROUPS),
        )));
    }

    /**
     * Nama ikon yang dipakai baris yang sudah ada.
     *
     * Dipakai agar nilai lama tetap bisa disimpan walau tidak ada di daftar,
     * supaya perubahan daftar di kemudian hari tidak mengunci data lama.
     *
     * @param  iterable<string|null>  $values
     * @return list<string>
     */
    public static function mergeExisting(iterable $values): array
    {
        $existing = [];

        foreach ($values as $value) {
            $value = trim((string) $value);

            if ($value !== '') {
                $existing[] = $value;
            }
        }

        return array_values(array_unique(array_merge($existing, self::names())));
    }

    public static function isValid(?string $name): bool
    {
        return $name === null || $name === '' || in_array($name, self::names(), true);
    }
}
