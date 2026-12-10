<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    use BelongsToFarm;

    public const TYPES = [
        'feeding' => 'Alimentation',
        'cleaning' => 'Nettoyage',
        'weighing' => 'Pesée',
        'health' => 'Intervention sanitaire',
        'other' => 'Autre',
    ];

    protected $fillable = ['flock_id', 'type', 'performed_at', 'description', 'cost'];

    protected function casts(): array
    {
        return ['performed_at' => 'date', 'cost' => 'decimal:2'];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
