<?php

namespace App\Policies;

use App\Models\User;

class RevenuePolicy extends FarmResourcePolicy
{
    protected array $readRoles = [User::ROLE_MANAGER];
}
