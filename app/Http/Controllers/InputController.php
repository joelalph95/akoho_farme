<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInputRequest;
use App\Models\Input;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;

class InputController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Input::class);

        return view('inputs.index', ['inputs' => Input::query()->orderBy('category')->orderBy('name')->get()]);
    }

    public function store(StoreInputRequest $request, StockService $stock)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $stock) {
            $input = Input::create(collect($data)->except('initial_quantity')->all());

            if (! empty($data['initial_quantity']) && $data['initial_quantity'] > 0) {
                $stock->initial($input, (float) $data['initial_quantity'], $request->user());
            }
        });

        return back()->with('success', 'Intrant créé.');
    }
}
