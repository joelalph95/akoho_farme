<?php

namespace App\Listeners;

use App\Events\VaccinationDone;
use Illuminate\Support\Facades\Log;

/** Traçabilité : chaque vaccination réalisée laisse une trace dans les logs. */
class LogVaccinationDone
{
    public function handle(VaccinationDone $event): void
    {
        $v = $event->vaccination;

        Log::info('Vaccination réalisée', [
            'farm_id' => $v->farm_id, 'flock_id' => $v->flock_id, 'vaccine' => $v->vaccine_name,
            'done_at' => $v->done_at?->toDateString(), 'by' => $v->performed_by,
        ]);
    }
}
