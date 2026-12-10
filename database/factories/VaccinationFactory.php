<?php

namespace Database\Factories;

use App\Models\Flock;
use App\Models\Vaccination;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Vaccination> */
class VaccinationFactory extends Factory
{
    protected $model = Vaccination::class;

    public function definition(): array
    {
        return [
            'flock_id' => Flock::factory(),
            'farm_id' => fn (array $a) => Flock::withoutGlobalScopes()->find($a['flock_id'])->farm_id,
            'vaccine_name' => 'Newcastle (La Sota)',
            'due_date' => today()->addDays(3),
            'status' => Vaccination::PENDING,
        ];
    }
}
