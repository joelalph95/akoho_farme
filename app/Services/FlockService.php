<?php

namespace App\Services;

use App\Models\Building;
use App\Models\Flock;
use App\Models\VaccinationProgram;
use DomainException;
use Illuminate\Support\Facades\DB;

class FlockService
{
    public function __construct(private VaccinationScheduleService $schedule)
    {
    }

    /**
     * Ouvre une bande : contrôle de capacité du bâtiment, création de la bande
     * et génération automatique de son calendrier vaccinal (une seule transaction).
     */
    public function open(array $data): Flock
    {
        return DB::transaction(function () use ($data) {
            $building = Building::query()->lockForUpdate()->findOrFail($data['building_id']);

            if ($building->status !== 'active') {
                throw new DomainException('Ce bâtiment est en maintenance.');
            }
            if ($building->occupancy() + (int) $data['initial_count'] > $building->capacity) {
                throw new DomainException(sprintf(
                    'Capacité dépassée : %d sujets déjà présents pour une capacité de %d.',
                    $building->occupancy(), $building->capacity
                ));
            }

            $flock = new Flock($data);
            $flock->forceFill([
                'farm_id' => $building->farm_id,
                'current_count' => $data['initial_count'],
                'status' => Flock::STATUS_ACTIVE,
            ])->save();

            if (! empty($data['vaccination_program_id'])) {
                $program = VaccinationProgram::query()->findOrFail($data['vaccination_program_id']);
                $this->schedule->generateForFlock($flock, $program);
            }

            return $flock;
        });
    }

    public function close(Flock $flock): Flock
    {
        $flock->forceFill(['status' => Flock::STATUS_CLOSED])->save();

        return $flock;
    }
}
