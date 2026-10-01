<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Ruang Kelas Digital',
            'Lab Komputer',
            'Lab Multimedia',
            'Perpustakaan',
            'Lapangan Olahraga',
            'Musala',
            'Kantin Sekolah',
            'Ruang Musik',
        ]).' '.(fake()->unique()->numberBetween(1, 999));

        return [
            'name' => $name,
            'description' => fake()->sentence(12),
            'category' => fake()->randomElement([
                'Ruang kelas', 'Laboratorium', 'Perpustakaan', 'Lapangan',
                'Fasilitas program keahlian', 'Ruang umum',
            ]),
            'location' => 'Gedung '.fake()->randomElement(['A', 'B', 'C', 'D']),
            'image' => null,
            'status' => 'available',
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    /**
     * Fasilitas yang sedang diperbaiki, sehingga harus hilang dari halaman publik.
     */
    public function maintenance(): static
    {
        return $this->state(fn (): array => ['status' => 'maintenance']);
    }

    public function limited(): static
    {
        return $this->state(fn (): array => ['status' => 'limited']);
    }

    public function category(string $category): static
    {
        return $this->state(fn (): array => ['category' => $category]);
    }
}
