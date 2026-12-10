<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Revenue;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\Feature\Concerns\CreatesFarmData;
use Tests\TestCase;

class DashboardCacheTest extends TestCase
{
    use CreatesFarmData, RefreshDatabase;

    public function test_indicators_are_cached_then_invalidated_on_write(): void
    {
        [$farm] = $this->farmWithUsers();
        $service = app(DashboardService::class);
        $key = DashboardService::cacheKey($farm->id);

        $service->indicators($farm->id);
        $this->assertTrue(Cache::has($key));

        $expense = new Expense(['category' => 'feed', 'amount' => 1000, 'date' => today()]);
        $expense->forceFill(['farm_id' => $farm->id])->save();

        $this->assertFalse(Cache::has($key), 'Le cache doit être invalidé après une écriture.');
    }

    public function test_margin_is_revenues_minus_expenses(): void
    {
        [$farm, $manager] = $this->farmWithUsers();

        foreach ([[Expense::class, 300], [Revenue::class, 1000]] as [$class, $amount]) {
            $row = new $class(['category' => 'other', 'amount' => $amount, 'date' => today()]);
            $row->forceFill(['farm_id' => $farm->id])->save();
        }

        $stats = app(DashboardService::class)->indicators($farm->id);

        $this->assertSame(700.0, $stats['margin']);
        $this->actingAs($manager)->get('/')->assertOk()->assertSee('Marge simplifiée');
    }

    public function test_dashboard_renders_for_agent_without_financial_figures(): void
    {
        [, , $agent] = $this->farmWithUsers();

        $this->actingAs($agent)->get('/')->assertOk()->assertDontSee('Marge simplifiée');
    }
}
