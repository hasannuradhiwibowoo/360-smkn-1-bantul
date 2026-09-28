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
     * Field yang isinya berupa tautan (untuk tipe input url).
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
     * Field yang isinya paragraf panjang (dipakai textarea).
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
     * Semua key setting milik halaman Join Us.
     *
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(static::labels());
    }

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
