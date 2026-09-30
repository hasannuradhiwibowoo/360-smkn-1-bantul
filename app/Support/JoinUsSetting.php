<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Daftar tunggal key setting untuk halaman Join Us.
 *
 * Dipakai oleh:
 *   - App\Support\SchoolContent::joinUs()   (membaca nilai publik)
 *   - App\Http\Controllers\Admin\JoinUsController (form admin)
 *   - Database\Seeders\JoinUsSettingSeeder  (nilai awal)
 *   - resources/views/admin/join-us/edit.blade.php (label form)
 *
 * Menambah field baru cukup di sini + di config('school.join_us_content').
 */
class JoinUsSetting
{
    /**
     * key => label form admin
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            'hero_badge' => 'Badge di atas judul',
            'hero_title' => 'Judul utama (H1)',
            'hero_subtitle' => 'Paragraf pembuka',
            'hero_cta_primary_label' => 'Tombol 1 — teks',
            'hero_cta_primary_url' => 'Tombol 1 — tautan',
            'hero_cta_secondary_label' => 'Tombol 2 — teks',
            'hero_cta_secondary_url' => 'Tombol 2 — tautan',
            'hero_cta_tertiary_label' => 'Tombol 3 — teks',
            'hero_cta_tertiary_url' => 'Tombol 3 — tautan',

            'stat_programs_value' => 'Statistik 1 — angka',
            'stat_programs_label' => 'Statistik 1 — keterangan',
            'stat_accreditation_value' => 'Statistik 2 — angka',
            'stat_accreditation_label' => 'Statistik 2 — keterangan',
            'stat_partners_value' => 'Statistik 3 — angka',
            'stat_partners_label' => 'Statistik 3 — keterangan',
            'stat_readiness_value' => 'Statistik 4 — angka',
            'stat_readiness_label' => 'Statistik 4 — keterangan',

            'benefits_eyebrow' => 'Keunggulan — label kecil',
            'benefits_title' => 'Keunggulan — judul',
            'benefits_subtitle' => 'Keunggulan — deskripsi',
            'programs_eyebrow' => 'Jurusan — label kecil',
            'programs_title' => 'Jurusan — judul',
            'programs_subtitle' => 'Jurusan — deskripsi',
            'organizations_eyebrow' => 'Organisasi — label kecil',
            'organizations_title' => 'Organisasi — judul',
            'organizations_subtitle' => 'Organisasi — deskripsi',
            'teachers_eyebrow' => 'Guru — label kecil',
            'teachers_title' => 'Guru — judul',
            'teachers_subtitle' => 'Guru — deskripsi',
            'teachers_search_placeholder' => 'Guru — placeholder pencarian',
            'teachers_empty_message' => 'Guru — pesan bila kosong',
            'teachers_count_suffix' => 'Guru — teks jumlah hasil',

            'alur_eyebrow' => 'Alur SPMB — label kecil',
            'alur_title' => 'Alur SPMB — judul',
            'alur_subtitle' => 'Alur SPMB — deskripsi',
            'faq_eyebrow' => 'FAQ — label kecil',
            'faq_title' => 'FAQ — judul',
            'faq_subtitle' => 'FAQ — deskripsi',

            'cta_title' => 'Ajakan bawah — judul',
            'cta_subtitle' => 'Ajakan bawah — deskripsi',
            'cta_primary_label' => 'Ajakan bawah — tombol utama teks',
            'cta_primary_url' => 'Ajakan bawah — tombol utama tautan',
            'cta_secondary_label' => 'Ajakan bawah — tombol kedua teks',
            'cta_secondary_url' => 'Ajakan bawah — tombol kedua tautan',
        ];
    }

    /**
     * Kelompok field untuk menyusun form admin.
     *
     * Kunci opsional pada tiap kelompok:
     *   repeatable    prefix key field berulang (benefit, alur, faq)
     *   item_label    nama satu baris field berulang di formulir
     *   repeat_fields nama field => label untuk tiap baris
     *
     * @return array<string, array{title: string, fields: list<string>}>
     */
    public static function groups(): array
    {
        return [
            'hero' => [
                'title' => 'Bagian Atas (Hero)',
                'fields' => [
                    'hero_badge', 'hero_title', 'hero_subtitle',
                    'hero_cta_primary_label', 'hero_cta_primary_url',
                    'hero_cta_secondary_label', 'hero_cta_secondary_url',
                    'hero_cta_tertiary_label', 'hero_cta_tertiary_url',
                ],
            ],
            'stats' => [
                'title' => 'Empat Angka Statistik',
                'fields' => [
                    'stat_programs_value', 'stat_programs_label',
                    'stat_accreditation_value', 'stat_accreditation_label',
                    'stat_partners_value', 'stat_partners_label',
                    'stat_readiness_value', 'stat_readiness_label',
                ],
            ],
            'benefits' => [
                'title' => 'Bagian Keunggulan',
                'fields' => ['benefits_eyebrow', 'benefits_title', 'benefits_subtitle'],
                'repeatable' => 'benefit',
                'item_label' => 'Kartu Keunggulan',
                'repeat_fields' => [
                    'title' => 'Judul kartu',
                    'desc' => 'Deskripsi',
                    'icon' => 'Ikon (Font Awesome)',
                ],
            ],
            'alur' => [
                'title' => 'Bagian Alur SPMB',
                'fields' => ['alur_eyebrow', 'alur_title', 'alur_subtitle'],
                'repeatable' => 'alur',
                'item_label' => 'Langkah',
                'repeat_fields' => [
                    'title' => 'Judul langkah',
                    'desc' => 'Keterangan',
                ],
            ],
            'faq' => [
                'title' => 'Bagian Tanya Jawab (FAQ)',
                'fields' => ['faq_eyebrow', 'faq_title', 'faq_subtitle'],
                'repeatable' => 'faq',
                'item_label' => 'Tanya Jawab',
                'repeat_fields' => [
                    'question' => 'Pertanyaan',
                    'answer' => 'Jawaban',
                ],
            ],
            'programs' => [
                'title' => 'Bagian Jurusan',
                'fields' => ['programs_eyebrow', 'programs_title', 'programs_subtitle'],
            ],
            'organizations' => [
                'title' => 'Bagian Organisasi',
                'fields' => ['organizations_eyebrow', 'organizations_title', 'organizations_subtitle'],
            ],
            'teachers' => [
                'title' => 'Bagian Guru',
                'fields' => [
                    'teachers_eyebrow', 'teachers_title', 'teachers_subtitle',
                    'teachers_search_placeholder', 'teachers_empty_message',
                    'teachers_count_suffix',
                ],
            ],
            'cta' => [
                'title' => 'Ajakan di Bagian Bawah',
                'fields' => [
                    'cta_title', 'cta_subtitle',
                    'cta_primary_label', 'cta_primary_url',
                    'cta_secondary_label', 'cta_secondary_url',
                ],
            ],
        ];
    }

    /**
     * Field yang isinya tautan (tombol / ajakan).
     *
     * Isinya boleh berupa URL lengkap, path relatif ("/kontak"), atau anchor
     * dalam halaman ("#join-jurusan") — tombol hero memang memakai anchor.
     * Karena itu validasinya lewat isValidLink(), bukan aturan `url` Laravel
     * yang menolak anchor dan path relatif.
     *
     * @return list<string>
     */
    public static function urlFields(): array
    {
        return [
            'hero_cta_primary_url', 'hero_cta_secondary_url', 'hero_cta_tertiary_url',
            'cta_primary_url', 'cta_secondary_url',
        ];
    }

    /**
     * Tautan yang boleh disimpan: URL lengkap, path relatif, atau anchor.
     */
    public static function isValidLink(string $value): bool
    {
        if (str_starts_with($value, '#') || str_starts_with($value, '/')) {
            return true;
        }

        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Field yang isinya paragraf panjang (dipakai textarea).
     *
     * Hanya untuk field tunggal. Field berulang ditangani fieldType() karena
     * tipenya ditentukan nama field-nya (desc, answer), bukan daftar tetap.
     *
     * @return list<string>
     */
    public static function longFields(): array
    {
        return [
            'hero_subtitle', 'benefits_subtitle', 'programs_subtitle',
            'organizations_subtitle', 'teachers_subtitle', 'cta_subtitle',
            'teachers_empty_message',
        ];
    }

    /**
     * Nama field berulang yang memakai textarea.
     *
     * @var list<string>
     */
    private const LONG_REPEAT_FIELDS = ['desc', 'answer'];

    /**
     * Tipe penyimpanan untuk sebuah key: 'textarea' atau 'text'.
     *
     * Dipakai controller untuk mengisi kolom `type` di tabel settings. Nilainya
     * sengaja hanya dua — kolom itu menyimpan jenis editor, bukan jenis input
     * HTML. Untuk memilih elemen input di formulir, lihat urlFields() dan
     * longFields().
     */
    public static function fieldType(string $key): string
    {
        if (in_array($key, static::longFields(), true)) {
            return 'textarea';
        }

        // Field berulang: benefit_0_desc, alur_2_desc, faq_1_answer, …
        $lastUnderscore = strrpos($key, '_');

        if ($lastUnderscore !== false) {
            $suffix = substr($key, $lastUnderscore + 1);

            if (in_array($suffix, self::LONG_REPEAT_FIELDS, true)) {
                return 'textarea';
            }
        }

        return 'text';
    }

    /**
     * Semua key setting milik halaman Join Us.
     *
     * Termasuk key field berulang (benefit_0_title, alur_2_desc, faq_1_answer, …)
     * supaya satu daftar ini cukup dipakai untuk validasi, penyimpanan, dan
     * pembacaan nilai.
     *
     * @return list<string>
     */
    public static function keys(): array
    {
        $keys = array_keys(static::labels());

        foreach (static::repeatables() as $prefix => $meta) {
            foreach (range(0, $meta['count'] - 1) as $index) {
                foreach (array_keys($meta['fields']) as $field) {
                    $keys[] = "{$prefix}_{$index}_{$field}";
                }
            }
        }

        return $keys;
    }

    /**
     * Blok field berulang: prefix => jumlah baris + label tiap field.
     *
     * Jumlah baris diturunkan dari data awal di config, jadi menambah satu
     * langkah alur cukup dilakukan di config('school.join_us_alur') dan
     * formulir admin ikut menyesuaikan sendiri.
     *
     * @return array<string, array{count: int, fields: array<string, string>}>
     */
    public static function repeatables(): array
    {
        $out = [];

        foreach (static::groups() as $group) {
            if (! isset($group['repeatable'])) {
                continue;
            }

            $prefix = $group['repeatable'];

            $out[$prefix] = [
                'count' => count(config('school.'.self::REPEAT_SOURCES[$prefix], [])),
                'fields' => $group['repeat_fields'],
            ];
        }

        return $out;
    }

    /**
     * Blok berulang siap pakai untuk formulir admin.
     *
     * Bedanya dengan repeatables(): tiap blok di sini membawa label tunggal
     * (dari groups()['title']), sehingga view cukup menulis satu loop.
     *
     * @return array<string, array{label: string, count: int, fields: array<string, string>}>
     */
    public static function repeatableForms(): array
    {
        $forms = [];

        foreach (static::groups() as $group) {
            if (! isset($group['repeatable'])) {
                continue;
            }

            $prefix = $group['repeatable'];
            $meta = static::repeatables()[$prefix];

            $forms[$prefix] = [
                'label' => $group['item_label'] ?? $group['title'],
                'count' => $meta['count'],
                'fields' => $meta['fields'],
            ];
        }

        return $forms;
    }

    /**
     * Nilai efektif sebuah blok berulang, urut sesuai indeks.
     *
     * @return list<array<string, string|null>>
     */
    public static function repeatValues(string $prefix): array
    {
        $meta = static::repeatables()[$prefix] ?? null;

        if ($meta === null) {
            return [];
        }

        $stored = Setting::group(Setting::GROUP_JOIN_US);
        $defaults = config('school.'.self::REPEAT_SOURCES[$prefix], []);
        $rows = [];

        for ($index = 0; $index < $meta['count']; $index++) {
            $row = [];

            foreach (array_keys($meta['fields']) as $field) {
                $key = "{$prefix}_{$index}_{$field}";
                $row[$field] = $stored[Setting::GROUP_JOIN_US.'.'.$key]
                    ?? ($defaults[$index][$field] ?? null);
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Peta prefix blok berulang ke key config data awalnya.
     *
     * @var array<string, string>
     */
    private const REPEAT_SOURCES = [
        'benefit' => 'join_us_benefit_items',
        'alur' => 'join_us_alur',
        'faq' => 'join_us_faq',
    ];

    /**
     * Nilai cadangan dari config bila baris setting belum ada.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        /** @var array<string, string> $defaults */
        $defaults = config('school.join_us_content', []);

        return $defaults;
    }

    /**
     * Nilai efektif: setting database bila ada, selain itu config.
     *
     * @return array<string, string|null>
     */
    public static function values(): array
    {
        $stored = Setting::group(Setting::GROUP_JOIN_US);
        $values = [];

        foreach (static::keys() as $key) {
            $full = static::fullKey($key);
            $values[$key] = $stored[$full] ?? (static::defaults()[$key] ?? null);
        }

        return $values;
    }

    /**
     * Key lengkap di tabel settings, contoh: join_us.hero_title
     */
    public static function fullKey(string $key): string
    {
        return Setting::GROUP_JOIN_US.'.'.$key;
    }
}
