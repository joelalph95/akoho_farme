<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaccinationProgramStep extends Model
{
    protected $fillable = ['age_days', 'vaccine_name', 'input_id', 'notes'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(VaccinationProgram::class, 'vaccination_program_id');
    }

    public function input(): BelongsTo
    {
        return $this->belongsTo(Input::class);
    }
}
