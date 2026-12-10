<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Production extends Model
{
    use BelongsToFarm;

    public const KINDS = ['eggs' => 'Œufs (nombre)', 'weight_kg' => 'Poids produit (kg)'];

    protected $fillable = ['date', 'kind', 'quantity'];

    protected function casts(): array
    {
        return ['date' => 'date', 'quantity' => 'decimal:2'];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }
}
