<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordVaccinationRequest;
use App\Jobs\CheckVaccinationDeadlines;
use App\Models\Flock;
use App\Models\Input;
use App\Models\Vaccination;
use App\Services\VaccinationScheduleService;
use DomainException;
use Illuminate\Http\Request;

class VaccinationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Vaccination::class);

        $status = $request->query('status');

        $vaccinations = Vaccination::query()->with('flock', 'performer')
            ->when($request->query('flock_id'), fn ($q, $v) => $q->where('flock_id', $v))
            ->when($request->query('from'), fn ($q, $v) => $q->whereDate('due_date', '>=', $v))
            ->when($request->query('to'), fn ($q, $v) => $q->whereDate('due_date', '<=', $v))
            ->when($status, fn ($q) => match ($status) {
                'done' => $q->where('status', Vaccination::DONE),
                'overdue' => $q->late(),
                'upcoming' => $q->upcoming(),
                'pending' => $q->where('status', '!=', Vaccination::DONE)->whereDate('due_date', '>', today()->addDays(Vaccination::UPCOMING_DAYS)),
                default => $q,
            })
            ->orderBy('due_date', $request->query('dir') === 'desc' ? 'desc' : 'asc')
            ->paginate(15)->withQueryString();

        return view('vaccinations.index', [
            'vaccinations' => $vaccinations,
            'flocks' => Flock::orderBy('code')->get(),
            'vaccines' => Input::where('category', 'vaccine')->orderBy('name')->get(),
        ]);
    }

    public function perform(RecordVaccinationRequest $request, Vaccination $vaccination, VaccinationScheduleService $service)
    {
        $data = $request->validated();
        $vaccine = ! empty($data['input_id']) ? Input::findOrFail($data['input_id']) : null;

        try {
            $service->perform($vaccination, $request->user(), $data['done_at'], $vaccine, isset($data['quantity_used']) ? (float) $data['quantity_used'] : null, $data['notes'] ?? null);
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['vaccination_' . $vaccination->id => $e->getMessage()]);
        }

        return back()->with('success', 'Vaccination enregistrée.');
    }

    /** Lance le job différé (nécessite `php artisan queue:work`). */
    public function check()
    {
        $this->authorize('create', Vaccination::class);
        CheckVaccinationDeadlines::dispatch();

        return back()->with('success', 'Contrôle des échéances envoyé à la file d\'attente.');
    }
}
