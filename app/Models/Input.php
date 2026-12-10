<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Intrant : aliment, vaccin, médicament, consommable. */
class Input extends Model
{
    use BelongsToFarm, HasFactory;

    public const CATEGORIES = [
        'feed' => 'Aliment',
        'vaccine' => 'Vaccin',
        'medicine' => 'Médicament',
        'supply' => 'Consommable',
    ];

    protected $fillable = ['name', 'category', 'unit', 'min_threshold', 'unit_cost'];

    protected function casts(): array
    {
        return [
            'quantity_available' => 'decimal:2',
            'min_threshold' => 'decimal:2',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isCritical(): bool
    {
        return (float) $this->quantity_available <= (float) $this->min_threshold;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
