<?php

namespace App\Events;

use App\Models\Vaccination;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Émis quand une vaccination dépasse son échéance sans avoir été réalisée. */
class VaccinationOverdue
{
    use Dispatchable, SerializesModels;

    public function __construct(public Vaccination $vaccination)
    {
    }
}
