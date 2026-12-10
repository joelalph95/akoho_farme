<?php

namespace App\Policies;

use App\Models\Flock;
use App\Models\User;

class FlockPolicy extends FarmResourcePolicy
{
    /** Déclarer une mortalité / une production : manager ET agent de la même ferme. */
    public function record(User $user, Flock $flock): bool
    {
        return $this->viewAny($user) && $this->sameFarm($user, $flock);
    }
}
