<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Flock;
use App\Models\Input;
use App\Models\StockMovement;
use App\Services\StockService;
use DomainException;
use InvalidArgumentException;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Input::class);

        $movements = StockMovement::query()->with('input', 'flock', 'user')
            ->when($request->query('input_id'), fn ($q, $v) => $q->where('input_id', $v))
            ->when($request->query('type'), fn ($q, $v) => $q->where('type', $v))
            ->latest()->latest('id')->paginate(15)->withQueryString();

        return view('stock.index', [
            'movements' => $movements,
            'inputs' => Input::orderBy('name')->get(),
            'flocks' => Flock::where('status', 'active')->orderBy('code')->get(),
        ]);
    }

    public function store(StoreStockMovementRequest $request, StockService $stock)
    {
        $data = $request->validated();
        $input = Input::findOrFail($data['input_id']);
        $flock = ! empty($data['flock_id']) ? Flock::findOrFail($data['flock_id']) : null;
        $user = $request->user();
        $qty = (float) $data['quantity'];

        try {
            match ($data['type']) {
                'entry' => $stock->entry($input, $qty, $user, isset($data['total_cost']) ? (float) $data['total_cost'] : null, $data['note'] ?? null),
                'consumption' => $stock->consume($input, $qty, $user, $flock, $data['note'] ?? null),
                'exit' => $stock->consume($input, $qty, $user, $flock, $data['note'] ?? null, StockMovement::TYPE_EXIT),
                'adjustment' => $stock->adjust($input, $qty, $user, $data['note'] ?? null),
            };
        } catch (DomainException|InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return back()->with('success', 'Mouvement de stock enregistré.');
    }
}
