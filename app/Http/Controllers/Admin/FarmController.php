<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFarmRequest;
use App\Models\Farm;

class FarmController extends Controller
{
    public function index()
    {
        return view('admin.farms', ['farms' => Farm::withCount('users', 'flocks')->orderBy('name')->get()]);
    }

    public function store(StoreFarmRequest $request)
    {
        Farm::create($request->validated() + ['type' => 'aviculture']);

        return back()->with('success', 'Exploitation créée.');
    }
}
