<?php

namespace App\Policies;

use App\Models\User;

class ExpensePolicy extends FarmResourcePolicy
{
    // Données financières : réservées au responsable
    protected array $readRoles = [User::ROLE_MANAGER];
}
