<?php

namespace App\Models\Concerns;

use App\Models\Farm;
use App\Scopes\FarmScope;
use App\Services\DashboardService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

trait BelongsToFarm
{
    protected static function bootBelongsToFarm(): void
    {
        // 1) Filtre automatique sur l'exploitation
        static::addGlobalScope(new FarmScope());

        // 2) À la création, rattache la ligne à l'exploitation de l'utilisateur connecté
        //    (farm_id n'est jamais dans $fillable : il ne vient jamais d'un formulaire)
        static::creating(function (Model $model) {
            if (empty($model->farm_id) && Auth::user()?->farm_id) {
                $model->farm_id = Auth::user()->farm_id;
            }
        });

        // 3) Invalidation du cache du tableau de bord à chaque écriture
        $invalidate = function (Model $model) {
            if ($model->farm_id) {
                Cache::forget(DashboardService::cacheKey($model->farm_id));
            }
        };
        static::saved($invalidate);
        static::deleted($invalidate);
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }
}
