<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Flock;
use App\Models\Input;
use App\Models\Vaccination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Feature\Concerns\CreatesFarmData;
use Tests\TestCase;

class FlockApiTest extends TestCase
{
    use CreatesFarmData, RefreshDatabase;

    public function test_api_requires_authentication(): void
    {
        $this->getJson('/api/flocks')->assertUnauthorized();
    }

    public function test_login_returns_a_token_usable_on_protected_routes(): void
    {
        [, $manager] = $this->farmWithUsers();

        $token = $this->postJson('/api/login', ['email' => $manager->email, 'password' => 'password'])
            ->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'name', 'role']])->json('token');

        $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/flocks')->assertOk();
    }

    public function test_wrong_credentials_are_rejected(): void
    {
        [, $manager] = $this->farmWithUsers();

        $this->postJson('/api/login', ['email' => $manager->email, 'password' => 'bad'])->assertUnauthorized();
    }

    public function test_show_returns_structured_json(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $flock = Flock::factory()->create(['farm_id' => $farm->id, 'code' => 'API-1']);
        Sanctum::actingAs($manager);

        $this->getJson("/api/flocks/{$flock->id}")->assertOk()->assertJsonStructure([
            'data' => ['id', 'code', 'status', 'age_in_days', 'initial_count', 'current_count', 'mortality_rate'],
        ])->assertJsonPath('data.code', 'API-1');
    }

    public function test_store_creates_a_flock_with_its_vaccination_calendar(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $building = Building::factory()->create(['farm_id' => $farm->id, 'capacity' => 5000]);
        $program = $this->programWithSteps($farm, [1, 14]);
        Sanctum::actingAs($manager);

        $this->postJson('/api/flocks', [
            'building_id' => $building->id, 'vaccination_program_id' => $program->id, 'code' => 'NEW-1',
            'breed' => 'Cobb 500', 'purpose' => 'chair', 'start_date' => today()->toDateString(),
            'initial_count' => 800, 'mortality_alert_threshold' => 5,
        ])->assertCreated()->assertJsonPath('data.code', 'NEW-1')->assertJsonPath('data.current_count', 800);

        $this->assertSame(2, Vaccination::count());
    }

    public function test_store_validates_input(): void
    {
        [, $manager] = $this->farmWithUsers();
        Sanctum::actingAs($manager);

        $this->postJson('/api/flocks', ['code' => ''])->assertUnprocessable()
            ->assertJsonValidationErrors(['building_id', 'code', 'breed', 'initial_count']);
    }

    public function test_agent_cannot_create_a_flock_through_the_api(): void
    {
        [$farm, , $agent] = $this->farmWithUsers();
        $building = Building::factory()->create(['farm_id' => $farm->id]);
        Sanctum::actingAs($agent);

        $this->postJson('/api/flocks', [
            'building_id' => $building->id, 'code' => 'AG', 'breed' => 'Cobb', 'purpose' => 'chair',
            'start_date' => today()->toDateString(), 'initial_count' => 10, 'mortality_alert_threshold' => 5,
        ])->assertForbidden();
    }

    public function test_update_only_changes_allowed_fields(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $flock = Flock::factory()->create(['farm_id' => $farm->id, 'initial_count' => 500, 'current_count' => 500]);
        Sanctum::actingAs($manager);

        $this->putJson("/api/flocks/{$flock->id}", ['notes' => 'RAS', 'current_count' => 9999, 'farm_id' => 999])->assertOk();

        $fresh = $flock->fresh();
        $this->assertSame('RAS', $fresh->notes);
        $this->assertSame(500, $fresh->current_count);   // non modifiable par l'API
        $this->assertSame($farm->id, $fresh->farm_id);   // idem
    }

    public function test_perform_vaccination_through_the_api(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $flock = Flock::factory()->create(['farm_id' => $farm->id]);
        $vaccine = Input::factory()->vaccine()->create(['farm_id' => $farm->id]);
        $due = Vaccination::factory()->create(['farm_id' => $farm->id, 'flock_id' => $flock->id, 'due_date' => today()]);
        $tooEarly = Vaccination::factory()->create(['farm_id' => $farm->id, 'flock_id' => $flock->id, 'due_date' => today()->addDays(20), 'vaccine_name' => 'Futur']);
        Sanctum::actingAs($manager);

        $this->postJson("/api/vaccinations/{$due->id}/perform", ['done_at' => today()->toDateString(), 'input_id' => $vaccine->id, 'quantity_used' => 100])
            ->assertOk()->assertJsonPath('data.status', 'done');

        $this->postJson("/api/vaccinations/{$tooEarly->id}/perform", ['done_at' => today()->toDateString()])
            ->assertUnprocessable()->assertJsonStructure(['message']);
    }
}
