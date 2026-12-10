<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecordVaccinationRequest;
use App\Http\Resources\VaccinationResource;
use App\Models\Input;
use App\Models\Vaccination;
use App\Services\VaccinationScheduleService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VaccinationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Vaccination::class);

        $items = Vaccination::query()
            ->when($request->query('flock_id'), fn ($q, $id) => $q->where('flock_id', $id))
            ->when($request->query('late'), fn ($q) => $q->late())
            ->orderBy('due_date')->paginate(20);

        return VaccinationResource::collection($items);
    }

    public function perform(RecordVaccinationRequest $request, Vaccination $vaccination, VaccinationScheduleService $service): JsonResponse|VaccinationResource
    {
        $data = $request->validated();
        $vaccine = isset($data['input_id']) ? Input::findOrFail($data['input_id']) : null;

        try {
            $done = $service->perform($vaccination, $request->user(), $data['done_at'], $vaccine, $data['quantity_used'] ?? null, $data['notes'] ?? null);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new VaccinationResource($done);
    }
}
