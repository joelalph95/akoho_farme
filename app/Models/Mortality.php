<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mortality extends Model
{
    use BelongsToFarm;

    protected $table = 'mortalities';

    protected $fillable = ['date', 'count', 'cause'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }
}
