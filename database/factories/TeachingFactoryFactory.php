<?php

namespace Database\Factories;

use App\Models\TeachingFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeachingFactory>
 */
class TeachingFactoryFactory extends Factory
{
    protected $model = TeachingFactory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'partner_name' => fake()->unique()->company(),
            'cooperation_type' => fake()->randomElement(['Kelas industri', 'Praktik kerja lapangan', 'Proyek bersama']),
            'year' => fake()->numberBetween(2023, 2026),
            'description' => fake()->sentence(12),
            'website' => null,
            'logo' => null,
            'image' => null,
            'image_alt' => null,
            'status' => TeachingFactory::STATUS_ACTIVE,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['status' => TeachingFactory::STATUS_INACTIVE]);
    }
}
