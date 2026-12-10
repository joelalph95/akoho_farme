<?php

namespace App\Http\Requests;

class StoreMortalityRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('record', $this->route('flock'));
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date', 'before_or_equal:today'],
            'count' => ['required', 'integer', 'min:1'],
            'cause' => ['nullable', 'string', 'max:150'],
        ];
    }
}
