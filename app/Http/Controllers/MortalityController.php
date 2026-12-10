<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMortalityRequest;
use App\Models\Flock;
use App\Services\MortalityService;
use DomainException;

class MortalityController extends Controller
{
    public function store(StoreMortalityRequest $request, Flock $flock, MortalityService $service)
    {
        $data = $request->validated();

        try {
            $service->record($flock, (int) $data['count'], $data['date'], $data['cause'] ?? null, $request->user());
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['count' => $e->getMessage()]);
        }

        return back()->with('success', 'Mortalité enregistrée.');
    }
}
