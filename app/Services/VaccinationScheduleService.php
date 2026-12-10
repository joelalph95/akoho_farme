<?php

namespace App\Services;

use App\Events\VaccinationDone;
use App\Models\Flock;
use App\Models\Input;
use App\Models\User;
use App\Models\Vaccination;
use App\Models\VaccinationProgram;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * CONTRAINTE MÉTIER : le calendrier de vaccination dépend de l'âge de la bande.
 *   échéance = date de mise en place + âge (en jours) de l'étape du programme.
 */
class VaccinationScheduleService
{
    /** Tolérance : on ne peut pas vacciner plus de N jours avant l'âge prévu. */
    public const EARLY_TOLERANCE_DAYS = 2;

    /** Génère le calendrier d'une bande à partir d'un programme. Retourne le nombre d'échéances créées. */
    public function generateForFlock(Flock $flock, VaccinationProgram $program): int
    {
        $created = 0;

        foreach ($program->steps()->get() as $step) {
            $exists = Vaccination::withoutGlobalScopes()
                ->where('flock_id', $flock->id)->where('program_step_id', $step->id)->exists();

            if ($exists) {
                continue; // idempotent : pas de doublon
            }

            $vaccination = new Vaccination([
                'vaccine_name' => $step->vaccine_name,
                'due_date' => $flock->start_date->copy()->addDays($step->age_days),
                'notes' => $step->notes,
            ]);
            $vaccination->forceFill([
                'farm_id' => $flock->farm_id, 'flock_id' => $flock->id, 'program_step_id' => $step->id,
                'input_id' => $step->input_id, 'status' => Vaccination::PENDING,
            ])->save();
            $created++;
        }

        return $created;
    }

    /**
     * Enregistre la réalisation d'une vaccination. Transaction unique :
     * vérification des règles -> consommation du vaccin (mouvement de stock) -> passage à "done".
     * Si le stock est insuffisant, RIEN n'est enregistré.
     */
    public function perform(Vaccination $vaccination, User $user, string $doneAt, ?Input $vaccine = null, ?float $quantityUsed = null, ?string $notes = null): Vaccination
    {
        return DB::transaction(function () use ($vaccination, $user, $doneAt, $vaccine, $quantityUsed, $notes) {
            $locked = Vaccination::query()->lockForUpdate()->findOrFail($vaccination->id);
            $flock = Flock::query()->findOrFail($locked->flock_id);
            $date = Carbon::parse($doneAt)->startOfDay();

            if ($locked->status === Vaccination::DONE) {
                throw new DomainException('Cette vaccination est déjà enregistrée comme réalisée.');
            }
            if (! $flock->isActive()) {
                throw new DomainException('La bande est clôturée : impossible d\'enregistrer une vaccination.');
            }
            if ($date->lt($flock->start_date)) {
                throw new DomainException('La vaccination ne peut pas précéder la mise en place de la bande.');
            }
            if ($date->isFuture()) {
                throw new DomainException('La date de vaccination ne peut pas être dans le futur.');
            }
            // Règle liée à l'âge : pas de vaccination trop en avance sur le calendrier
            if ($date->lt($locked->due_date->copy()->subDays(self::EARLY_TOLERANCE_DAYS))) {
                throw new DomainException(sprintf(
                    'Trop tôt : cette vaccination est prévue à J+%d (le %s).',
                    $flock->start_date->diffInDays($locked->due_date),
                    $locked->due_date->format('d/m/Y')
                ));
            }

            if ($vaccine && $quantityUsed && $quantityUsed > 0) {
                app(StockService::class)->consume(
                    $vaccine, $quantityUsed, $user, $flock,
                    sprintf('Vaccination %s - bande %s', $locked->vaccine_name, $flock->code)
                );
            }

            $locked->forceFill([
                'status' => Vaccination::DONE, 'done_at' => $date->toDateString(),
                'input_id' => $vaccine?->id ?? $locked->input_id, 'quantity_used' => $quantityUsed,
                'performed_by' => $user->id, 'notes' => $notes ?: $locked->notes,
            ])->save();

            VaccinationDone::dispatch($locked);

            return $locked;
        });
    }
}
