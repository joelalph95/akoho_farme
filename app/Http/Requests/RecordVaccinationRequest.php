<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class RecordVaccinationRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('perform', $this->route('vaccination'));
    }

    public function rules(): array
    {
        return [
            'done_at' => ['required', 'date', 'before_or_equal:today'],
            'input_id' => ['nullable', Rule::exists('inputs', 'id')->where('farm_id', $this->user()->farm_id)->where('category', 'vaccine')],
            'quantity_used' => ['nullable', 'numeric', 'gt:0', 'required_with:input_id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
