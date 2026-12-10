<?php

namespace App\Http\Requests;

use App\Models\Activity;

class StoreActivityRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Activity::class);
    }

    public function rules(): array
    {
        return [
            'flock_id' => ['required', $this->existsInFarm('flocks')],
            'type' => ['required', 'in:' . implode(',', array_keys(Activity::TYPES))],
            'performed_at' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:1000'],
            'cost' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
