<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\StoreProgramStepRequest;
use App\Models\Input;
use App\Models\VaccinationProgram;

class VaccinationProgramController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', VaccinationProgram::class);

        return view('programs.index', ['programs' => VaccinationProgram::query()->withCount('steps')->orderBy('name')->get()]);
    }

    public function store(StoreProgramRequest $request)
    {
        $program = VaccinationProgram::create($request->validated());

        return redirect()->route('programs.show', $program)->with('success', 'Programme créé : ajoutez ses étapes.');
    }

    public function show(VaccinationProgram $program)
    {
        $this->authorize('view', $program);

        return view('programs.show', [
            'program' => $program->load('steps.input'),
            'vaccines' => Input::where('category', 'vaccine')->orderBy('name')->get(),
        ]);
    }

    public function storeStep(StoreProgramStepRequest $request, VaccinationProgram $program)
    {
        $program->steps()->create($request->validated());

        return back()->with('success', 'Étape ajoutée (valable pour les prochaines bandes).');
    }
}
