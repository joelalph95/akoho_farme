<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Expense;
use App\Models\Flock;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request, FinanceService $finance)
    {
        $this->authorize('viewAny', Expense::class);

        $farmId = $request->user()->farm_id;

        $expenses = Expense::query()->with('flock')
            ->when($request->query('category'), fn ($q, $v) => $q->where('category', $v))
            ->when($request->query('flock_id'), fn ($q, $v) => $q->where('flock_id', $v))
            ->latest('date')->latest('id')->paginate(12)->withQueryString();

        return view('finance.expenses', [
            'expenses' => $expenses,
            'flocks' => Flock::orderBy('code')->get(),
            'totals' => $finance->totals($farmId),
            'marginByFlock' => $finance->marginByFlock($farmId),
        ]);
    }

    public function store(StoreExpenseRequest $request)
    {
        Expense::create($request->validated());

        return back()->with('success', 'Dépense enregistrée.');
    }
}
