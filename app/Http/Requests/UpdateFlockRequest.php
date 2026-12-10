<?php

namespace App\Http\Requests;

class UpdateFlockRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('flock'));
    }

    public function rules(): array
    {
        return [
            'expected_end_date' => ['sometimes', 'nullable', 'date'],
            'mortality_alert_threshold' => ['sometimes', 'numeric', 'between:0,100'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
