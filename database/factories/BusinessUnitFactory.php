<?php

namespace Database\Factories;

use App\Models\BusinessUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessUnit>
 */
class BusinessUnitFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Skansaba IT Solution',
            'K-Tuba Digital Printing',
            'Skansaba Store',
            'SPOIN',
            'Bank Mini Sekolah',
            'Kafetaria Sekolah',
        ]).' '.fake()->unique()->numberBetween(1, 999);

        return [
            'name' => $name,
            'program' => fake()->randomElement([
                'Teknik Komputer dan Jaringan (TKJ)',
                'Rekayasa Perangkat Lunak (RPL)',
                'Desain Komunikasi Visual (DKV)',
                'Akuntansi (AKL)',
                'Manajemen Perkantoran dan Layanan Bisnis (MPLB)',
            ]),
            'description' => fake()->sentence(12),
            'image' => null,
            'image_alt' => fake()->sentence(4),
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    /**
     * Unit tanpa program, supaya jalur "Dikelola oleh …" yang disembunyikan
     * pada kartu punya data uji.
     */
    public function withoutProgram(): static
    {
        return $this->state(fn (): array => ['program' => null]);
    }
}
