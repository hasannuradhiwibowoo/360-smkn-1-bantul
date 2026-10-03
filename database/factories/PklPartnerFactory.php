<?php

namespace Database\Factories;

use App\Models\PklPartner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PklPartner>
 */
class PklPartnerFactory extends Factory
{
    protected $model = PklPartner::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'category' => fake()->randomElement(['PT', 'CV', 'Instansi Pemerintah']),
            'address' => fake()->address(),
            'leader' => fake()->name(),
            'website' => null,
            'description' => fake()->sentence(12),
            'image' => null,
            'image_alt' => null,
            'sort_order' => 0,
        ];
    }
}
