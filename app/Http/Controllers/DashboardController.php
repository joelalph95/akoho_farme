<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Input;
use App\Models\Vaccination;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $dashboard)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.users.index');
        }

        return view('dashboard', [
            'stats' => $dashboard->indicators($user->farm_id), // mis en cache
            'criticalInputs' => Input::query()->whereColumn('quantity_available', '<=', 'min_threshold')->get(),
            'lateVaccinations' => Vaccination::query()->late()->with('flock')->orderBy('due_date')->limit(8)->get(),
            'upcomingVaccinations' => Vaccination::query()->upcoming()->with('flock')->orderBy('due_date')->limit(8)->get(),
            'recentActivities' => Activity::query()->with('flock', 'user')->latest('performed_at')->latest('id')->limit(6)->get(),
        ]);
    }
}
