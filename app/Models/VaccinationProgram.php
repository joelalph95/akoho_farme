<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Programme de vaccination paramétrable (à faire valider par un vétérinaire). */
class VaccinationProgram extends Model
{
    use BelongsToFarm;

    protected $fillable = ['name', 'description', 'validated_by', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function steps(): HasMany
    {
        return $this->hasMany(VaccinationProgramStep::class)->orderBy('age_days');
    }
}
