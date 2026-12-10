<?php

namespace App\Exceptions;

use App\Models\Input;
use DomainException;

class InsufficientStockException extends DomainException
{
    public function __construct(public readonly Input $input, public readonly float $requested)
    {
        parent::__construct(sprintf(
            'Stock insuffisant pour « %s » : %s %s disponible(s), %s demandé(s).',
            $input->name,
            rtrim(rtrim((string) $input->quantity_available, '0'), '.'),
            $input->unit,
            rtrim(rtrim(number_format($requested, 2, '.', ''), '0'), '.')
        ));
    }
}
