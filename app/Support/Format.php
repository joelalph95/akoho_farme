<?php

namespace App\Support;

class Format
{
    public static function money(float|int|string|null $value): string
    {
        return number_format((float) $value, 0, ',', ' ') . ' ' . config('farm.currency', 'Ar');
    }
}
