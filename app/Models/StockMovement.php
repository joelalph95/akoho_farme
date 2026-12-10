<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use BelongsToFarm;

    public const TYPE_INITIAL = 'initial';
    public const TYPE_ENTRY = 'entry';
    public const TYPE_EXIT = 'exit';
    public const TYPE_CONSUMPTION = 'consumption';
    public const TYPE_ADJUSTMENT = 'adjustment';

    public const TYPES = [
        self::TYPE_INITIAL => 'Stock initial',
        self::TYPE_ENTRY => 'Entrée',
        self::TYPE_EXIT => 'Sortie',
        self::TYPE_CONSUMPTION => 'Consommation',
        self::TYPE_ADJUSTMENT => 'Ajustement',
    ];

    protected $fillable = ['type', 'quantity_change', 'balance_after', 'note'];

    protected function casts(): array
    {
        return ['quantity_change' => 'decimal:2', 'balance_after' => 'decimal:2'];
    }

    public function input(): BelongsTo
    {
        return $this->belongsTo(Input::class);
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
