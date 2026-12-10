<?php

namespace App\Http\Requests;

use App\Models\Flock;

class StoreFlockRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Flock::class);
    }

    public function rules(): array
    {
        return [
            'building_id' => ['required', $this->existsInFarm('buildings')],
            'vaccination_program_id' => ['nullable', $this->existsInFarm('vaccination_programs')],
            'code' => ['required', 'string', 'max:30', $this->uniqueInFarm('flocks', 'code')],
            'breed' => ['required', 'string', 'max:80'],
            'purpose' => ['required', 'in:chair,ponte'],
            'start_date' => ['required', 'date', 'before_or_equal:today'],
            'expected_end_date' => ['nullable', 'date', 'after:start_date'],
            'initial_count' => ['required', 'integer', 'min:1', 'max:1000000'],
            'mortality_alert_threshold' => ['required', 'numeric', 'between:0,100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return ['building_id' => 'bâtiment', 'initial_count' => 'effectif initial', 'start_date' => 'date de mise en place'];
    }
}
