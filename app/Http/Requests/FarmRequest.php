<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

/**
 * Base des Form Requests métier : les règles "exists" et "unique" sont restreintes
 * à l'exploitation de l'utilisateur => impossible de référencer la donnée d'une autre ferme.
 */
abstract class FarmRequest extends FormRequest
{
    protected function existsInFarm(string $table): Exists
    {
        return Rule::exists($table, 'id')->where('farm_id', $this->user()?->farm_id);
    }

    protected function uniqueInFarm(string $table, string $column): Unique
    {
        return Rule::unique($table, $column)->where('farm_id', $this->user()?->farm_id);
    }
}
