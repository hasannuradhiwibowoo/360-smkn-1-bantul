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
}
