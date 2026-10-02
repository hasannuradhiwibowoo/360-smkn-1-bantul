<?php

namespace App\Support;

use App\Models\Organization;
use App\Models\Subject;
use App\Models\Teacher;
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
     * Logo mitra untuk strip beranda.
     *
     * Sumbernya entri config('school.partners') yang sama dengan
     * partnerDirectory(); key gambar sekarang `image` mengikuti struktur
     * direktori mitra, jadi dua konsumen tidak mungkin kehilangan sinkron.
     *
     * @return list<array{name: string, logo: string, url: string}>
     */
    public static function partners(): array
    {
        return array_map(
            fn (array $partner): array => [
                'name' => $partner['name'],
                'logo' => $partner['image'],
                'url' => asset('gambar/kerjasama/'.$partner['image']),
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
     * Direktori mitra kerja sama untuk halaman /kerja-sama dan detailnya.
     *
     * Sumber datanya satu: config('school.partners'). Semua konsumen
     * (grid beranda, halaman daftar, filter kategori, pencarian, halaman
     * detail) memakai method ini, sehingga ketika nanti diganti menjadi
     * Laravel REST API cukup method ini yang dialihkan ke HTTP client.
     *
     * Bentuknya mengikuti struktur yang nanti dikirim oleh
     * `GET /api/partners` (id, slug, name, fullName, image, category,
     * shortDescription, mainService, partnershipDescription, note, website).
     *
     * @return list<array<string, mixed>>
     */
    public static function partnerDirectory(): array
    {
        return array_values(array_map(
            fn (array $partner): array => [
                'id' => $partner['id'],
                'slug' => $partner['slug'],
                'name' => $partner['name'],
                'fullName' => $partner['fullName'],
                'image' => asset('gambar/kerjasama/'.$partner['image']),
                'category' => $partner['category'],
                'shortDescription' => $partner['shortDescription'],
                'mainService' => $partner['mainService'],
                'partnershipDescription' => $partner['partnershipDescription'],
                'note' => $partner['note'],
                'website' => $partner['website'],
            ],
            config('school.partners', []),
        ));
    }

    /**
     * Satu mitra berdasarkan slug, atau null bila tidak ditemukan.
     */
    public static function partner(string $slug): ?array
    {
        return Arr::first(
            static::partnerDirectory(),
            fn (array $partner): bool => $partner['slug'] === $slug,
        );
    }

    /**
     * Daftar kategori mitra yang benar-benar terpakai, urut abjad —
     * dipakai untuk chip filter agar tidak ada kategori tanpa kartu.
     *
     * @return list<string>
     */
    public static function partnerCategories(): array
    {
        $categories = array_column(static::partnerDirectory(), 'category');

        return array_values(array_unique(array_filter($categories)));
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
     * Sumbernya tabel organizations, bukan config, supaya perubahan dari
     * admin.organizations benar-benar sampai ke halaman publik. Sebelumnya
     * fungsi ini membaca config dan akibatnya menu admin Organisasi bisa
     * disimpan tanpa mengubah apa pun di halaman ini.
     *
     * Nilai config tetap dipakai sebagai cadangan per baris: kalau sebuah
     * kolom masih kosong (misalnya admin baru mengisi nama dan deskripsi),
     * isinya diambil dari entri config dengan slug yang sama. Dengan begitu
     * organisasi hasil seeding lama tidak kehilangan ikon atau labelnya, dan
     * database kosong pun halaman tetap tampil seperti semula.
     *
     * @return list<array{name: string, slug: string, badge: string, description: string, points: list<string>, icon: string}>
     */
    public static function joinUsOrganizations(): array
    {
        $fallbacks = collect(config('school.join_us_organizations', []))->keyBy('slug');

        $organizations = Organization::query()
            ->active()
            ->ordered()
            ->get();

        if ($organizations->isEmpty()) {
            return $fallbacks->values()->all();
        }

        return $organizations->map(function (Organization $organization) use ($fallbacks): array {
            $fallback = $fallbacks->get($organization->slug, []);

            return [
                'name' => $organization->name ?: ($fallback['name'] ?? ''),
                'slug' => $organization->slug,
                'badge' => $organization->badge ?: ($fallback['badge'] ?? ''),
                'icon' => $organization->icon ?: ($fallback['icon'] ?? ''),
                'description' => $organization->description ?: ($fallback['description'] ?? ''),
                // Poin disimpan sebagai array di kolom JSON. Kalau kosong,
                // dipakai poin dari config supaya kartu tidak kehilangan
                // daftar benefitnya.
                'points' => filled($organization->points)
                    ? array_values($organization->points)
                    : ($fallback['points'] ?? []),
            ];
        })->all();
    }

    /**
     * Chip filter mata pelajaran di bagian Guru Normada.
     *
     * Chip di halaman publik dulu ditulis tetap di Blade, sehingga mata
     * pelajaran yang ditambahkan staf tidak pernah punya chip sendiri. Sekarang
     * chip dibaca dari tabel subjects.
     *
     * Koleksi guru sengaja diterima sebagai parameter, bukan di-query ulang di
     * sini: koleksi yang sama persis yang merender kartu guru, sehingga
     * kesesuaian chip dengan kartu terjaga secara struktural. Chip hanya dibuat
     * untuk mapel yang benar-benar punya guru normada aktif — tanpa syarat itu
     * akan muncul chip yang selalu menampilkan keadaan kosong.
     *
     * Tidak ada cadangan dari config seperti pada joinUsOrganizations():
     * cadangan di sini justru menghasilkan chip tanpa kartu pasangan.
     *
     * @param  iterable<Teacher>  $teachers  guru normada aktif
     * @return list<array{name: string, label: string, icon: string}>
     */
    public static function joinUsSubjects(iterable $teachers): array
    {
        $names = collect($teachers)
            ->map(fn (Teacher $teacher): ?string => $teacher->subject?->name)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($names === []) {
            return [];
        }

        return Subject::query()
            ->whereIn('name', $names)
            ->ordered()
            ->get(['id', 'name', 'chip_label', 'icon'])
            ->map(fn (Subject $subject): array => [
                // `name`, BUKAN `chip_label`: join-us.js mencocokkan
                // data-subject chip dengan data-subject kartu guru, dan kartu
                // memakai $teacher->subject->name. Kalau chip memakai teks
                // pendeknya, chip "IPAS & Seni" tidak akan pernah cocok dengan
                // kartu mana pun.
                'name' => $subject->name,
                'label' => $subject->chip_label ?: $subject->name,
                'icon' => $subject->icon ?: 'book',
            ])
            ->all();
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
