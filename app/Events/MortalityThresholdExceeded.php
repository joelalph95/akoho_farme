<?php

namespace App\Events;

use App\Models\Flock;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** MODULE PERSONNEL : taux de mortalité d'une bande au-dessus de son seuil d'alerte. */
class MortalityThresholdExceeded implements ShouldDispatchAfterCommit
{
    use Dispatchable, SerializesModels;

    public function __construct(public Flock $flock, public float $rate)
    {
    }
}
