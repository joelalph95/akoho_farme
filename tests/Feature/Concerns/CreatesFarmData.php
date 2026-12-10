<?php

namespace Tests\Feature\Concerns;

use App\Models\Farm;
use App\Models\User;
use App\Models\VaccinationProgram;

trait CreatesFarmData
{
    /** @return array{0: Farm, 1: User, 2: User} ferme, responsable, agent */
    protected function farmWithUsers(): array
    {
        $farm = Farm::factory()->create();

        return [
            $farm,
            User::factory()->manager($farm)->create(),
            User::factory()->agent($farm)->create(),
        ];
    }

    protected function programWithSteps(Farm $farm, array $ages = [1, 7, 21]): VaccinationProgram
    {
        $program = new VaccinationProgram(['name' => 'Programme test', 'is_active' => true]);
        $program->forceFill(['farm_id' => $farm->id])->save();

        foreach ($ages as $age) {
            $program->steps()->create(['age_days' => $age, 'vaccine_name' => "Vaccin J{$age}"]);
        }

        return $program;
    }
}
