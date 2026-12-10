<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    use BelongsToFarm, HasFactory;

    protected $fillable = ['code', 'name', 'capacity', 'location', 'status'];

    public function flocks(): HasMany
    {
        return $this->hasMany(Flock::class);
    }

    /** Nombre de sujets actuellement présents dans ce bâtiment (bandes actives). */
    public function occupancy(): int
    {
        return (int) $this->flocks()->where('status', Flock::STATUS_ACTIVE)->sum('current_count');
    }
}
