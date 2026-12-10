<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Politique de base : deux contrôles cumulés
 *  1) le modèle appartient à la MÊME exploitation que l'utilisateur ;
 *  2) le rôle de l'utilisateur permet l'action.
 * L'administrateur de la plateforme gère les comptes, pas les données métier.
 */
abstract class FarmResourcePolicy
{
    /** Rôles autorisés à consulter. */
    protected array $readRoles = [User::ROLE_MANAGER, User::ROLE_AGENT];

    /** Rôles autorisés à créer / modifier / supprimer. */
    protected array $writeRoles = [User::ROLE_MANAGER];

    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? false : null;
    }

    protected function sameFarm(User $user, Model $model): bool
    {
        return $user->farm_id !== null && $user->farm_id === $model->farm_id;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, $this->readRoles, true);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->viewAny($user) && $this->sameFarm($user, $model);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, $this->writeRoles, true);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->create($user) && $this->sameFarm($user, $model);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->update($user, $model);
    }
}
