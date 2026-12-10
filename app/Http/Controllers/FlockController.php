<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFlockRequest;
use App\Models\Building;
use App\Models\Flock;
use App\Models\VaccinationProgram;
use App\Services\FlockService;
use DomainException;
use Illuminate\Http\Request;

class FlockController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Flock::class);

        $sort = in_array($request->query('sort'), ['code', 'start_date', 'current_count'], true) ? $request->query('sort') : 'start_date';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $flocks = Flock::query()->with('building')->withSum('mortalities', 'count')
            ->when($request->query('q'), fn ($q, $s) => $q->where(fn ($w) => $w->where('code', 'like', "%{$s}%")->orWhere('breed', 'like', "%{$s}%")))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('flocks.index', compact('flocks'));
    }

    public function create()
    {
        $this->authorize('create', Flock::class);

        return view('flocks.create', [
            'buildings' => Building::where('status', 'active')->orderBy('code')->get(),
            'programs' => VaccinationProgram::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreFlockRequest $request, FlockService $service)
    {
        try {
            $flock = $service->open($request->validated());
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['initial_count' => $e->getMessage()]);
        }

        return redirect()->route('flocks.show', $flock)->with('success', 'Bande créée et calendrier de vaccination généré.');
    }

    public function show(Flock $flock)
    {
        $this->authorize('view', $flock);

        $flock->load('building', 'program')->loadSum('mortalities', 'count');

        return view('flocks.show', [
            'flock' => $flock,
            'vaccinations' => $flock->vaccinations()->orderBy('due_date')->get(),
            'mortalities' => $flock->mortalities()->latest('date')->limit(10)->get(),
            'productions' => $flock->productions()->latest('date')->limit(10)->get(),
            'activities' => $flock->activities()->with('user')->latest('performed_at')->limit(10)->get(),
        ]);
    }

    public function close(Flock $flock, FlockService $service)
    {
        $this->authorize('update', $flock);
        $service->close($flock);

        return back()->with('success', 'Bande clôturée.');
    }
}
