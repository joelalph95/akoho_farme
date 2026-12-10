<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vaccination;

class VaccinationPolicy extends FarmResourcePolicy
{
    /** Enregistrer une vaccination réalisée : manager et agent de la même ferme. */
    public function perform(User $user, Vaccination $vaccination): bool
    {
        return $this->viewAny($user) && $this->sameFarm($user, $vaccination);
    }
}
