<?php

namespace App\Listeners;

use App\Events\StockCritical;
use App\Models\User;
use App\Notifications\CriticalStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class NotifyManagersOfCriticalStock implements ShouldQueue
{
    public function handle(StockCritical $event): void
    {
        $managers = User::where('farm_id', $event->input->farm_id)->where('role', User::ROLE_MANAGER)->get();

        Notification::send($managers, new CriticalStockNotification($event->input));

        Log::warning('Stock critique', ['farm_id' => $event->input->farm_id, 'input' => $event->input->name]);
    }
}
