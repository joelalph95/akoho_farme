<?php

namespace Database\Factories;

use App\Models\Farm;
use App\Models\Input;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Input> */
class InputFactory extends Factory
{
    protected $model = Input::class;

    public function definition(): array
    {
        return [
            'farm_id' => Farm::factory(),
            'name' => 'Intrant ' . fake()->unique()->word(),
            'category' => 'feed',
            'unit' => 'kg',
            'quantity_available' => 100,
            'min_threshold' => 20,
            'unit_cost' => 2500,
        ];
    }

    public function vaccine(): static
    {
        return $this->state(['category' => 'vaccine', 'unit' => 'dose', 'quantity_available' => 1000, 'min_threshold' => 200]);
    }
}
