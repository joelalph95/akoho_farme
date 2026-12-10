<?php

namespace Database\Factories;

use App\Models\Building;
use App\Models\Farm;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Building> */
class BuildingFactory extends Factory
{
    protected $model = Building::class;

    public function definition(): array
    {
        return [
            'farm_id' => Farm::factory(),
            'code' => 'P' . fake()->unique()->numberBetween(1, 9999),
            'name' => 'Poulailler ' . fake()->word(),
            'capacity' => 3000,
            'location' => fake()->streetName(),
            'status' => 'active',
        ];
    }
}
