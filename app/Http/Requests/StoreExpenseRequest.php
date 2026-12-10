<?php

namespace App\Http\Requests;

use App\Models\Expense;

class StoreExpenseRequest extends FarmRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Expense::class);
    }

    public function rules(): array
    {
        return [
            'flock_id' => ['nullable', $this->existsInFarm('flocks')],
            'category' => ['required', 'in:' . implode(',', array_keys(Expense::CATEGORIES))],
            'amount' => ['required', 'numeric', 'gt:0'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
