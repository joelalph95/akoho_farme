<?php

namespace App\Listeners;

use App\Events\VaccinationOverdue;
use App\Models\User;
use App\Notifications\VaccinationOverdueNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class NotifyManagersOfOverdueVaccination implements ShouldQueue
{
    public function handle(VaccinationOverdue $event): void
    {
        $managers = User::where('farm_id', $event->vaccination->farm_id)->where('role', User::ROLE_MANAGER)->get();

        Notification::send($managers, new VaccinationOverdueNotification($event->vaccination->loadMissing('flock')));
    }
}
