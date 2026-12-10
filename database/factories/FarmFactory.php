<?php

namespace Database\Factories;

use App\Models\Farm;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Farm> */
class FarmFactory extends Factory
{
    protected $model = Farm::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company() . ' (ferme)',
            'location' => fake()->city(),
            'type' => 'aviculture',
            'capacity' => fake()->numberBetween(2000, 10000),
            'status' => 'active',
        ];
    }
}
