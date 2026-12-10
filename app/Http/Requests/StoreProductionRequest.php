<?php

namespace App\Http\Requests;

class StoreProductionRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('record', $this->route('flock'));
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date', 'before_or_equal:today'],
            'kind' => ['required', 'in:eggs,weight_kg'],
            'quantity' => ['required', 'numeric', 'gt:0'],
        ];
    }
}
