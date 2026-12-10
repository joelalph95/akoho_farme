<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFlockRequest;
use App\Http\Requests\UpdateFlockRequest;
use App\Http\Resources\FlockResource;
use App\Models\Flock;
use App\Services\FlockService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FlockController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Flock::class);

        $flocks = Flock::query()->with('building')->withSum('mortalities', 'count')
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('q'), fn ($q, $s) => $q->where('code', 'like', "%{$s}%"))
            ->latest('start_date')->paginate(15);

        return FlockResource::collection($flocks);
    }

    public function show(Flock $flock): FlockResource
    {
        $this->authorize('view', $flock);

        return new FlockResource($flock->load('building', 'vaccinations')->loadSum('mortalities', 'count'));
    }

    public function store(StoreFlockRequest $request, FlockService $service): JsonResponse
    {
        try {
            $flock = $service->open($request->validated());
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return (new FlockResource($flock->load('building')))->response()->setStatusCode(201);
    }

    public function update(UpdateFlockRequest $request, Flock $flock): FlockResource
    {
        $flock->update($request->validated());

        return new FlockResource($flock->loadSum('mortalities', 'count'));
    }
}
