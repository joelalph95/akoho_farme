<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Revenue;

class FinanceService
{
    /** Marge simplifiée = Recettes - Dépenses. */
    public function totals(int $farmId, ?string $from = null, ?string $to = null): array
    {
        $expenses = Expense::withoutGlobalScopes()->where('farm_id', $farmId)
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))->sum('amount');

        $revenues = Revenue::withoutGlobalScopes()->where('farm_id', $farmId)
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))->sum('amount');

        return [
            'expenses' => (float) $expenses,
            'revenues' => (float) $revenues,
            'margin' => round((float) $revenues - (float) $expenses, 2),
        ];
    }

    /** Marge par bande (campagne) : permet de repérer les bandes les plus rentables. */
    public function marginByFlock(int $farmId): array
    {
        $exp = Expense::withoutGlobalScopes()->where('farm_id', $farmId)->whereNotNull('flock_id')
            ->selectRaw('flock_id, SUM(amount) as total')->groupBy('flock_id')->pluck('total', 'flock_id');
        $rev = Revenue::withoutGlobalScopes()->where('farm_id', $farmId)->whereNotNull('flock_id')
            ->selectRaw('flock_id, SUM(amount) as total')->groupBy('flock_id')->pluck('total', 'flock_id');

        $rows = [];
        foreach ($exp->keys()->merge($rev->keys())->unique() as $flockId) {
            $rows[$flockId] = [
                'expenses' => (float) ($exp[$flockId] ?? 0),
                'revenues' => (float) ($rev[$flockId] ?? 0),
                'margin' => round((float) ($rev[$flockId] ?? 0) - (float) ($exp[$flockId] ?? 0), 2),
            ];
        }

        return $rows;
    }
}
