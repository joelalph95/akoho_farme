<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Models\Activity;
use App\Models\Flock;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Activity::class);

        $sort = in_array($request->query('sort'), ['performed_at', 'cost'], true) ? $request->query('sort') : 'performed_at';

        $activities = Activity::query()->with('flock', 'user')
            ->when($request->query('flock_id'), fn ($q, $v) => $q->where('flock_id', $v))
            ->when($request->query('type'), fn ($q, $v) => $q->where('type', $v))
            ->when($request->query('user_id'), fn ($q, $v) => $q->where('user_id', $v))
            ->when($request->query('from'), fn ($q, $v) => $q->whereDate('performed_at', '>=', $v))
            ->when($request->query('to'), fn ($q, $v) => $q->whereDate('performed_at', '<=', $v))
            ->when($request->query('q'), fn ($q, $v) => $q->where('description', 'like', "%{$v}%"))
            ->orderBy($sort, $request->query('dir') === 'asc' ? 'asc' : 'desc')->orderByDesc('id')
            ->paginate(12)->withQueryString();

        return view('activities.index', [
            'activities' => $activities,
            'flocks' => Flock::orderBy('code')->get(),
            'users' => User::where('farm_id', $request->user()->farm_id)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreActivityRequest $request)
    {
        $activity = new Activity($request->validated());
        $activity->cost = $request->validated('cost') ?? 0;
        $activity->user_id = $request->user()->id;
        $activity->save();

        return back()->with('success', 'Activité enregistrée.');
    }
}
