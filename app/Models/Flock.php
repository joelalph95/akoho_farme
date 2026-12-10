<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Bande de volailles (lot d'élevage). */
class Flock extends Model
{
    use BelongsToFarm, HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_CLOSED = 'closed';

    public const PURPOSES = ['chair' => 'Poulets de chair', 'ponte' => 'Pondeuses'];

    // current_count, status et farm_id sont gérés par les Services, jamais par un formulaire
    protected $fillable = [
        'building_id', 'vaccination_program_id', 'code', 'breed', 'purpose',
        'start_date', 'expected_end_date', 'initial_count',
        'mortality_alert_threshold', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'expected_end_date' => 'date',
            'mortality_alert_threshold' => 'decimal:2',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(VaccinationProgram::class, 'vaccination_program_id');
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function mortalities(): HasMany
    {
        return $this->hasMany(Mortality::class);
    }

    public function productions(): HasMany
    {
        return $this->hasMany(Production::class);
    }

    /** Âge de la bande en jours (base du calendrier de vaccination). */
    protected function ageInDays(): Attribute
    {
        return Attribute::get(fn () => max(0, (int) $this->start_date->copy()->startOfDay()->diffInDays(now()->startOfDay())));
    }

    /** Taux de mortalité cumulé en % (mortalité totale / effectif initial). */
    public function mortalityRate(): float
    {
        if ($this->initial_count <= 0) {
            return 0.0;
        }
        $dead = $this->mortalities_sum_count ?? $this->mortalities()->sum('count');

        return round(((int) $dead / $this->initial_count) * 100, 2);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
