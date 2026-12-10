<?php

namespace App\Services;

use App\Models\Flock;
use App\Models\Input;
use App\Models\Vaccination;
use App\Models\Building;
use Illuminate\Support\Facades\Cache;

/**
 * CACHE : les indicateurs agrégés (coûteux) sont mis en cache 10 minutes par exploitation.
 * INVALIDATION : le trait BelongsToFarm supprime la clé à chaque création / modification /
 * suppression d'une donnée de l'exploitation (voir Models/Concerns/BelongsToFarm.php).
 */
class DashboardService
{
    public const TTL_SECONDS = 600;

    public function __construct(private FinanceService $finance)
    {
    }

    public static function cacheKey(int|string $farmId): string
    {
        return "dashboard:farm:{$farmId}";
    }

    public function indicators(int $farmId): array
    {
        return Cache::remember(self::cacheKey($farmId), self::TTL_SECONDS, fn () => $this->compute($farmId));
    }

    private function compute(int $farmId): array
    {
        $flocks = Flock::withoutGlobalScopes()->where('farm_id', $farmId);
        $active = (clone $flocks)->where('status', Flock::STATUS_ACTIVE);

        $liveBirds = (int) (clone $active)->sum('current_count');
        $initialTotal = (int) (clone $active)->sum('initial_count');
        $dead = max(0, $initialTotal - $liveBirds);

        $finance = $this->finance->totals($farmId);

        // Taux de conformité vaccinale = vaccinations faites à temps / échéances déjà arrivées
        $dueSoFar = Vaccination::withoutGlobalScopes()->where('farm_id', $farmId)->whereDate('due_date', '<=', today())->count();
        $onTime = Vaccination::withoutGlobalScopes()->where('farm_id', $farmId)->where('status', Vaccination::DONE)
            ->whereColumn('done_at', '<=', 'due_date')->count();

        return [
            'active_flocks' => (clone $active)->count(),
            'buildings' => Building::withoutGlobalScopes()->where('farm_id', $farmId)->count(),
            'live_birds' => $liveBirds,
            'critical_stocks' => Input::withoutGlobalScopes()->where('farm_id', $farmId)
                ->whereColumn('quantity_available', '<=', 'min_threshold')->count(),
            'overdue_vaccinations' => Vaccination::withoutGlobalScopes()->where('farm_id', $farmId)
                ->where('status', '!=', Vaccination::DONE)->whereDate('due_date', '<', today())->count(),
            'upcoming_vaccinations' => Vaccination::withoutGlobalScopes()->where('farm_id', $farmId)
                ->where('status', '!=', Vaccination::DONE)->whereDate('due_date', '>=', today())
                ->whereDate('due_date', '<=', today()->addDays(Vaccination::UPCOMING_DAYS))->count(),
            'expenses' => $finance['expenses'],
            'revenues' => $finance['revenues'],
            'margin' => $finance['margin'],
            // Indicateurs calculés supplémentaires
            'mortality_rate' => $initialTotal > 0 ? round($dead / $initialTotal * 100, 2) : 0.0,
            'cost_per_bird' => $liveBirds > 0 ? round($finance['expenses'] / $liveBirds, 2) : 0.0,
            'vaccination_compliance' => $dueSoFar > 0 ? round($onTime / $dueSoFar * 100, 1) : null,
        ];
    }
}
