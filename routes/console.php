<?php

use App\Jobs\CheckVaccinationDeadlines;
use Illuminate\Support\Facades\Schedule;

// Contrôle quotidien des échéances de vaccination (via la file d'attente)
// En production : * * * * * php artisan schedule:run
Schedule::job(new CheckVaccinationDeadlines())->dailyAt('06:00');
