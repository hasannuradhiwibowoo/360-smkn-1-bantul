<?php

namespace App\Support;

use Illuminate\Support\Arr;

class SchoolContent
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function programs(): array
    {
        return config('school.programs', []);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function program(string $slug): ?array
    {
        return Arr::first(
            static::programs(),
            fn (array $program): bool => $program['slug'] === $slug,
        );
    }

    /**
     * @return list<array{name: string, logo: string, url: string}>
     */
    public static function partners(): array
    {
        return array_map(
            fn (array $partner): array => [
                'name' => $partner['name'],
                'logo' => $partner['logo'],
                'url' => asset('gambar/kerjasama/'.$partner['logo']),
            ],
            config('school.partners', []),
        );
    }

    /**
     * @return list<array<string, string>>
     */
    public static function socials(): array
    {
        return config('school.socials', []);
    }

    /**
     * @return list<string>
     */
    public static function extracurriculars(): array
    {
        return config('school.extracurriculars', []);
    }

    /**
     * @return list<string>
     */
    public static function organizations(): array
    {
        return config('school.organizations', []);
    }

    /**
     * @return array<string, mixed>
     */
    public static function contact(): array
    {
        return config('school.contact', []);
    }

    /**
     * @return array<string, mixed>
     */
    public static function hero(): array
    {
        return config('school.hero', []);
    }

    /**
     * Konten halaman Join Us: nilai admin (tabel settings) menimpa config.
     *
     * @return array<string, string|null>
     */
    public static function joinUs(): array
    {
        return JoinUsSetting::values();
    }

    /**
     * Empat kartu statistik di hero Join Us.
     *
     * @param  array<string, string|null>  $content
     * @return list<array{value: string|null, label: string|null, icon: string}>
     */
    public static function joinUsStats(array $content): array
    {
        return [
            ['value' => $content['stat_programs_value'] ?? null, 'label' => $content['stat_programs_label'] ?? null, 'icon' => 'layers'],
            ['value' => $content['stat_accreditation_value'] ?? null, 'label' => $content['stat_accreditation_label'] ?? null, 'icon' => 'award'],
            ['value' => $content['stat_partners_value'] ?? null, 'label' => $content['stat_partners_label'] ?? null, 'icon' => 'building'],
            ['value' => $content['stat_readiness_value'] ?? null, 'label' => $content['stat_readiness_label'] ?? null, 'icon' => 'briefcase'],
        ];
    }

    /**
     * Organisasi siswa untuk kartu di halaman Join Us.
     *
     * @return list<array{name: string, slug: string, badge: string, description: string, points: list<string>, icon: string}>
     */
    public static function joinUsOrganizations(): array
    {
        return config('school.join_us_organizations', []);
    }

    /**
     * Langkah alur SPMB: nilai admin menimpa data awal di config.
     *
     * @return list<array<string, string|null>>
     */
    public static function joinUsAlur(): array
    {
        return JoinUsSetting::repeatValues('alur');
    }

    /**
     * Kartu keunggulan: nilai admin menimpa data awal di config.
     *
     * @return list<array<string, string|null>>
     */
    public static function joinUsBenefits(): array
    {
        return JoinUsSetting::repeatValues('benefit');
    }

    /**
     * Tanya jawab: nilai admin menimpa data awal di config.
     *
     * @return list<array<string, string|null>>
     */
    public static function joinUsFaq(): array
    {
        return JoinUsSetting::repeatValues('faq');
    }
}
