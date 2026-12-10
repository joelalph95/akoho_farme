<?php

namespace App\Http\Requests;

use App\Models\VaccinationProgram;

class StoreProgramRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', VaccinationProgram::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'validated_by' => ['nullable', 'string', 'max:120'],
        ];
    }
}
