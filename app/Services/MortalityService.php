<?php

namespace App\Services;

use App\Events\MortalityThresholdExceeded;
use App\Models\Flock;
use App\Models\Mortality;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * MODULE PERSONNEL : suivi de la mortalité avec alerte automatique.
 * Quand le taux cumulé franchit le seuil d'alerte de la bande, un événement est émis.
 */
class MortalityService
{
    public function record(Flock $flock, int $count, string $date, ?string $cause, User $user): Mortality
    {
        return DB::transaction(function () use ($flock, $count, $date, $cause, $user) {
            $locked = Flock::query()->lockForUpdate()->findOrFail($flock->id);

            if (! $locked->isActive()) {
                throw new DomainException('Bande clôturée : mortalité non enregistrable.');
            }
            if ($count > $locked->current_count) {
                throw new DomainException("Impossible : seulement {$locked->current_count} sujets vivants dans cette bande.");
            }

            $rateBefore = $locked->mortalityRate();

            $mortality = new Mortality(['date' => $date, 'count' => $count, 'cause' => $cause]);
            $mortality->forceFill(['farm_id' => $locked->farm_id, 'flock_id' => $locked->id, 'user_id' => $user->id])->save();

            $locked->current_count -= $count;
            $locked->save();

            $rateAfter = $locked->mortalityRate();
            $threshold = (float) $locked->mortality_alert_threshold;

            if ($rateBefore < $threshold && $rateAfter >= $threshold) {
                MortalityThresholdExceeded::dispatch($locked, $rateAfter);
            }

            return $mortality;
        });
    }
}
