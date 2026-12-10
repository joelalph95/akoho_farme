<?php

namespace App\Http\Requests;

use App\Models\Input;

class StoreInputRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Input::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', $this->uniqueInFarm('inputs', 'name')],
            'category' => ['required', 'in:' . implode(',', array_keys(Input::CATEGORIES))],
            'unit' => ['required', 'string', 'max:20'],
            'min_threshold' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'initial_quantity' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
