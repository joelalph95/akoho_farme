<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBuildingRequest;
use App\Models\Building;

class BuildingController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Building::class);

        return view('buildings.index', ['buildings' => Building::query()->orderBy('code')->get()]);
    }

    public function store(StoreBuildingRequest $request)
    {
        Building::create($request->validated());

        return back()->with('success', 'Bâtiment ajouté.');
    }
}
