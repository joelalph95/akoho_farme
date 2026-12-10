<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * ISOLATION SaaS : toute requête sur un modèle "métier" est automatiquement
 * restreinte à l'exploitation de l'utilisateur connecté.
 * Un utilisateur de la ferme A ne peut donc JAMAIS lire ni modifier une ligne
 * de la ferme B, même s'il devine un identifiant dans l'URL (=> 404).
 *
 * Sans utilisateur connecté (jobs, seeders, console) le scope ne filtre pas :
 * ces traitements filtrent explicitement par farm_id.
 */
class FarmScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        if ($user && $user->farm_id) {
            $builder->where($model->getTable() . '.farm_id', $user->farm_id);
        }
    }
}
