<?php

namespace Tests\Feature;

use App\Events\StockCritical;
use App\Exceptions\InsufficientStockException;
use App\Models\Input;
use App\Models\StockMovement;
use App\Notifications\CriticalStockNotification;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Concerns\CreatesFarmData;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use CreatesFarmData, RefreshDatabase;

    private function context(float $quantity = 5, float $threshold = 2): array
    {
        [$farm, $manager] = $this->farmWithUsers();
        $input = Input::factory()->create(['farm_id' => $farm->id, 'quantity_available' => $quantity, 'min_threshold' => $threshold]);
        $this->actingAs($manager);

        return [$farm, $manager, $input];
    }

    public function test_consumption_decreases_stock_and_records_a_movement(): void
    {
        [, $manager, $input] = $this->context();

        $movement = app(StockService::class)->consume($input, 3, $manager);

        $this->assertEquals(2.00, $input->fresh()->quantity_available);
        $this->assertEquals(-3.00, $movement->quantity_change);
        $this->assertEquals(2.00, $movement->balance_after);
    }

    /** RÈGLE CRITIQUE : jamais de stock négatif, et la transaction est annulée. */
    public function test_negative_stock_is_refused_and_nothing_is_written(): void
    {
        [, $manager, $input] = $this->context(5);

        try {
            app(StockService::class)->consume($input, 6, $manager);
            $this->fail('Une InsufficientStockException était attendue.');
        } catch (InsufficientStockException) {
            // attendu
        }

        $this->assertEquals(5.00, $input->fresh()->quantity_available);
        $this->assertSame(0, StockMovement::count());
    }

    /** Scénario du cahier des charges : les 5 derniers sacs ne peuvent être pris qu'une seule fois. */
    public function test_the_last_units_cannot_be_withdrawn_twice(): void
    {
        [, $manager, $input] = $this->context(5, 0);
        $service = app(StockService::class);

        $service->consume($input, 5, $manager); // 1re opération : OK

        $this->expectException(InsufficientStockException::class);
        $service->consume($input, 5, $manager); // 2e opération : refusée (stock relu après verrou)
    }

    public function test_entry_with_cost_creates_stock_movement_and_expense_together(): void
    {
        [$farm, $manager, $input] = $this->context(5);

        app(StockService::class)->entry($input, 10, $manager, 25000);

        $this->assertEquals(15.00, $input->fresh()->quantity_available);
        $this->assertDatabaseHas('expenses', ['farm_id' => $farm->id, 'amount' => 25000]);
    }

    public function test_critical_event_is_dispatched_once_when_crossing_the_threshold(): void
    {
        [, $manager, $input] = $this->context(5, 2);
        Event::fake([StockCritical::class]);
        $service = app(StockService::class);

        $service->consume($input, 1, $manager); // 5 -> 4 : au-dessus du seuil
        Event::assertNotDispatched(StockCritical::class);

        $service->consume($input, 3, $manager); // 4 -> 1 : passe sous le seuil
        $service->consume($input, 1, $manager); // 1 -> 0 : déjà critique, pas de nouvelle alerte

        Event::assertDispatchedTimes(StockCritical::class, 1);
    }

    public function test_managers_are_notified_when_stock_becomes_critical(): void
    {
        [, $manager, $input] = $this->context(5, 2);
        Notification::fake();

        app(StockService::class)->consume($input, 4, $manager);

        Notification::assertSentTo($manager, CriticalStockNotification::class);
    }
}
