<?php

namespace App\Listeners;

use App\Events\MortalityThresholdExceeded;
use App\Models\User;
use App\Notifications\HighMortalityNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class NotifyManagersOfHighMortality implements ShouldQueue
{
    public function handle(MortalityThresholdExceeded $event): void
    {
        $managers = User::where('farm_id', $event->flock->farm_id)->where('role', User::ROLE_MANAGER)->get();

        Notification::send($managers, new HighMortalityNotification($event->flock, $event->rate));
    }
}
