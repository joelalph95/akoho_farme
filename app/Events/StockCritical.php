<?php

namespace App\Events;

use App\Models\Input;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Émis quand le stock d'un intrant passe sous son seuil minimum. */
class StockCritical implements ShouldDispatchAfterCommit
{
    use Dispatchable, SerializesModels;

    public function __construct(public Input $input)
    {
    }
}
