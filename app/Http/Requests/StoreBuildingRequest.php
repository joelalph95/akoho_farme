<?php

namespace App\Http\Requests;

use App\Models\Building;

class StoreBuildingRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Building::class);
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', $this->uniqueInFarm('buildings', 'code')],
            'name' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1'],
            'location' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:active,maintenance'],
        ];
    }
}
