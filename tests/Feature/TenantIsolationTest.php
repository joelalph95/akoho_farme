<?php

namespace Tests\Feature;

use App\Models\Flock;
use App\Models\Input;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Laravel\Sanctum\Sanctum;
use Tests\Feature\Concerns\CreatesFarmData;
use Tests\TestCase;

/** RÈGLE CRITIQUE : un utilisateur de la ferme A ne voit jamais les données de la ferme B. */
class TenantIsolationTest extends TestCase
{
    use CreatesFarmData, RefreshDatabase;

    public function test_manager_cannot_open_a_flock_of_another_farm(): void
    {
        [$farmA, $managerA] = $this->farmWithUsers();
        [$farmB] = $this->farmWithUsers();
        $flockB = Flock::factory()->create(['farm_id' => $farmB->id]);

        $this->actingAs($managerA)->get(route('flocks.show', $flockB))->assertNotFound();
    }

    public function test_flock_list_only_contains_own_farm_data(): void
    {
        [$farmA, $managerA] = $this->farmWithUsers();
        [$farmB] = $this->farmWithUsers();
        $own = Flock::factory()->create(['farm_id' => $farmA->id, 'code' => 'MINE-001']);
        $foreign = Flock::factory()->create(['farm_id' => $farmB->id, 'code' => 'OTHER-999']);

        $this->actingAs($managerA)->get(route('flocks.index'))
            ->assertOk()->assertSee('MINE-001')->assertDontSee('OTHER-999');
    }

    public function test_policy_denies_access_to_other_farm_model_even_without_scope(): void
    {
        [$farmA, $managerA] = $this->farmWithUsers();
        [$farmB] = $this->farmWithUsers();
        $flockB = Flock::factory()->create(['farm_id' => $farmB->id]);

        $this->assertTrue(Gate::forUser($managerA)->denies('view', $flockB));
        $this->assertTrue(Gate::forUser($managerA)->denies('update', $flockB));
    }

    public function test_api_does_not_expose_other_farm_data(): void
    {
        [$farmA, $managerA] = $this->farmWithUsers();
        [$farmB] = $this->farmWithUsers();
        $flockB = Flock::factory()->create(['farm_id' => $farmB->id]);
        $inputB = Input::factory()->create(['farm_id' => $farmB->id]);

        Sanctum::actingAs($managerA);

        $this->getJson("/api/flocks/{$flockB->id}")->assertNotFound();
        $this->getJson("/api/inputs/{$inputB->id}")->assertNotFound();
        $this->getJson('/api/flocks')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_cannot_attach_a_flock_to_a_building_of_another_farm(): void
    {
        [$farmA, $managerA] = $this->farmWithUsers();
        [$farmB] = $this->farmWithUsers();
        $buildingB = \App\Models\Building::factory()->create(['farm_id' => $farmB->id]);

        $this->actingAs($managerA)->post(route('flocks.store'), [
            'building_id' => $buildingB->id, 'code' => 'X1', 'breed' => 'Cobb', 'purpose' => 'chair',
            'start_date' => today()->toDateString(), 'initial_count' => 100, 'mortality_alert_threshold' => 5,
        ])->assertSessionHasErrors('building_id');

        $this->assertDatabaseMissing('flocks', ['code' => 'X1']);
    }
}
