<?php

namespace Tests\Feature;

use App\Events\MortalityThresholdExceeded;
use App\Models\Flock;
use App\Services\MortalityService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\Feature\Concerns\CreatesFarmData;
use Tests\TestCase;

/** Module personnel : suivi de mortalité avec alerte de seuil. */
class MortalityTest extends TestCase
{
    use CreatesFarmData, RefreshDatabase;

    public function test_recording_mortality_reduces_the_live_count(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $flock = Flock::factory()->create(['farm_id' => $farm->id, 'initial_count' => 1000, 'current_count' => 1000]);

        app(MortalityService::class)->record($flock, 20, today()->toDateString(), 'Stress', $manager);

        $this->assertSame(980, $flock->fresh()->current_count);
        $this->assertEquals(2.0, $flock->fresh()->mortalityRate());
    }

    public function test_alert_event_fires_when_threshold_is_crossed(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $flock = Flock::factory()->create(['farm_id' => $farm->id, 'initial_count' => 1000, 'current_count' => 1000, 'mortality_alert_threshold' => 5]);
        Event::fake([MortalityThresholdExceeded::class]);
        $service = app(MortalityService::class);

        $service->record($flock, 40, today()->toDateString(), null, $manager);  // 4 % : pas d'alerte
        Event::assertNotDispatched(MortalityThresholdExceeded::class);

        $service->record($flock, 15, today()->toDateString(), null, $manager);  // 5,5 % : alerte
        Event::assertDispatchedTimes(MortalityThresholdExceeded::class, 1);
    }

    public function test_cannot_declare_more_deaths_than_live_birds(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $flock = Flock::factory()->create(['farm_id' => $farm->id, 'initial_count' => 100, 'current_count' => 100]);

        $this->expectException(DomainException::class);
        app(MortalityService::class)->record($flock, 101, today()->toDateString(), null, $manager);
    }
}
