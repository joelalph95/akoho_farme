<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vaccination extends Model
{
    use BelongsToFarm, HasFactory;

    public const PENDING = 'pending';
    public const OVERDUE = 'overdue';
    public const DONE = 'done';

    /** Une échéance est "à venir" si elle tombe dans les N prochains jours. */
    public const UPCOMING_DAYS = 7;

    // Tous les champs sensibles (status, done_at, performed_by...) sont écrits par le Service
    protected $fillable = ['vaccine_name', 'due_date', 'notes'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'done_at' => 'date',
            'overdue_notified_at' => 'datetime',
            'quantity_used' => 'decimal:2',
        ];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }

    public function step(): BelongsTo
    {
        return $this->belongsTo(VaccinationProgramStep::class, 'program_step_id');
    }

    public function input(): BelongsTo
    {
        return $this->belongsTo(Input::class);
    }

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    /** En retard = non réalisée et échéance dépassée (calculé, donc toujours exact). */
    public function scopeLate(Builder $query): Builder
    {
        return $query->where('status', '!=', self::DONE)->whereDate('due_date', '<', today());
    }

    public function scopeUpcoming(Builder $query, int $days = self::UPCOMING_DAYS): Builder
    {
        return $query->where('status', '!=', self::DONE)
            ->whereDate('due_date', '>=', today())
            ->whereDate('due_date', '<=', today()->addDays($days));
    }

    /** Statut affiché : done | overdue | upcoming | pending. */
    public function displayStatus(): string
    {
        if ($this->status === self::DONE) {
            return 'done';
        }
        if ($this->due_date->lt(today())) {
            return 'overdue';
        }
        if ($this->due_date->lte(today()->addDays(self::UPCOMING_DAYS))) {
            return 'upcoming';
        }

        return 'pending';
    }

    public function statusLabel(): string
    {
        return match ($this->displayStatus()) {
            'done' => 'Réalisée',
            'overdue' => 'En retard',
            'upcoming' => 'À venir',
            default => 'Planifiée',
        };
    }

    public function statusColor(): string
    {
        return match ($this->displayStatus()) {
            'done' => 'success',
            'overdue' => 'danger',
            'upcoming' => 'warning',
            default => 'secondary',
        };
    }
}
