<?php

namespace App\Policies;

use App\Models\User;

class InputPolicy extends FarmResourcePolicy
{
    /** Saisir une consommation : manager et agent. */
    public function consume(User $user): bool
    {
        return $user->isManager() || $user->isAgent();
    }

    /** Entrées en stock et ajustements : manager uniquement. */
    public function restock(User $user): bool
    {
        return $user->isManager();
    }
}
