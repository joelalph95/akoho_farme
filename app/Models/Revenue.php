<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revenue extends Model
{
    use BelongsToFarm;

    public const CATEGORIES = ['birds' => 'Vente de volailles', 'eggs' => "Vente d'œufs", 'other' => 'Autre'];

    protected $fillable = ['flock_id', 'category', 'amount', 'date', 'description'];

    protected function casts(): array
    {
        return ['date' => 'date', 'amount' => 'decimal:2'];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }
}
