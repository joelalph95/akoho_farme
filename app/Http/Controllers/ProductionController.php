<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductionRequest;
use App\Models\Flock;

class ProductionController extends Controller
{
    public function store(StoreProductionRequest $request, Flock $flock)
    {
        $production = $flock->productions()->make($request->validated());
        $production->forceFill(['farm_id' => $flock->farm_id, 'user_id' => $request->user()->id])->save();

        return back()->with('success', 'Production enregistrée.');
    }
}
