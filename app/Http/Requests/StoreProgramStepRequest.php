<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreProgramStepRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('program'));
    }

    public function rules(): array
    {
        return [
            'age_days' => ['required', 'integer', 'between:0,400'],
            'vaccine_name' => ['required', 'string', 'max:120'],
            'input_id' => ['nullable', Rule::exists('inputs', 'id')->where('farm_id', $this->user()->farm_id)->where('category', 'vaccine')],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
