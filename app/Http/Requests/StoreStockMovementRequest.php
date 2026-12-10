<?php

namespace App\Http\Requests;

use App\Models\Input;

class StoreStockMovementRequest extends FarmRequest
{
    public function authorize(): bool
    {
        // entrée / sortie / ajustement : manager ; consommation : manager ou agent
        return $this->input('type') === 'consumption'
            ? $this->user()->can('consume', Input::class)
            : $this->user()->can('restock', Input::class);
    }

    public function rules(): array
    {
        return [
            'input_id' => ['required', $this->existsInFarm('inputs')],
            'type' => ['required', 'in:entry,exit,consumption,adjustment'],
            'quantity' => ['required', 'numeric', $this->input('type') === 'adjustment' ? 'min:0' : 'gt:0', 'max:9999999'],
            'flock_id' => ['nullable', $this->existsInFarm('flocks')],
            'total_cost' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
