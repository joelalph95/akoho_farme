<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRevenueRequest;
use App\Models\Flock;
use App\Models\Revenue;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function index(Request $request, FinanceService $finance)
    {
        $this->authorize('viewAny', Revenue::class);

        return view('finance.revenues', [
            'revenues' => Revenue::query()->with('flock')->latest('date')->latest('id')->paginate(12),
            'flocks' => Flock::orderBy('code')->get(),
            'totals' => $finance->totals($request->user()->farm_id),
        ]);
    }

    public function store(StoreRevenueRequest $request)
    {
        Revenue::create($request->validated());

        return back()->with('success', 'Recette enregistrée.');
    }
}
