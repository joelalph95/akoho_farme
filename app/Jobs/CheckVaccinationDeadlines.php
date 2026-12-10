<?php

namespace App\Jobs;

use App\Events\VaccinationOverdue;
use App\Models\Flock;
use App\Models\Vaccination;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Tâche différée (queue) et planifiée chaque jour (routes/console.php) :
 * passe en "overdue" les vaccinations dont l'échéance est dépassée
 * et déclenche UNE seule alerte par vaccination (overdue_notified_at).
 * Pas d'utilisateur connecté ici => on travaille sans le scope, tous clients confondus.
 */
class CheckVaccinationDeadlines implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): int
    {
        $count = 0;

        Vaccination::withoutGlobalScopes()
            ->where('status', Vaccination::PENDING)
            ->whereDate('due_date', '<', today())
            ->whereNull('overdue_notified_at')
            ->whereIn('flock_id', Flock::withoutGlobalScopes()->where('status', Flock::STATUS_ACTIVE)->select('id'))
            ->with('flock')
            ->eachById(function (Vaccination $vaccination) use (&$count) {
                $vaccination->forceFill(['status' => Vaccination::OVERDUE, 'overdue_notified_at' => now()])->save();
                VaccinationOverdue::dispatch($vaccination);
                $count++;
            });

        Log::info('Contrôle des échéances vaccinales terminé', ['vaccinations_en_retard' => $count]);

        return $count;
    }
}
