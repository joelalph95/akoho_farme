<?php

namespace App\Policies;

use App\Models\User;

class ActivityPolicy extends FarmResourcePolicy
{
    // Les agents enregistrent aussi les activités quotidiennes
    protected array $writeRoles = [User::ROLE_MANAGER, User::ROLE_AGENT];
}
