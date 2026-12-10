<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use BelongsToFarm;

    public const CATEGORIES = [
        'feed' => 'Aliments', 'labor' => "Main-d'œuvre", 'treatment' => 'Traitements',
        'transport' => 'Transport', 'energy' => 'Énergie', 'other' => 'Autre',
    ];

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
