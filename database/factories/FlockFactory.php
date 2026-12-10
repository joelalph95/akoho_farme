<?php

namespace Database\Factories;

use App\Models\Building;
use App\Models\Farm;
use App\Models\Flock;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Flock> */
class FlockFactory extends Factory
{
    protected $model = Flock::class;

    public function definition(): array
    {
        $count = fake()->numberBetween(500, 1500);

        return [
            'farm_id' => Farm::factory(),
            'building_id' => fn (array $attrs) => Building::factory()->create(['farm_id' => $attrs['farm_id']])->id,
            'code' => 'B-' . fake()->unique()->numberBetween(1000, 99999),
            'breed' => 'Cobb 500',
            'purpose' => 'chair',
            'start_date' => today()->subDays(10),
            'expected_end_date' => today()->addDays(35),
            'initial_count' => $count,
            'current_count' => $count,
            'status' => 'active',
            'mortality_alert_threshold' => 5,
        ];
    }

    public function startedDaysAgo(int $days): static
    {
        return $this->state(['start_date' => today()->subDays($days)]);
    }
}
