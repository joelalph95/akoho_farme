<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Input;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesFarmData;
use Tests\TestCase;

/** Les autorisations sont contrôlées CÔTÉ SERVEUR (pas seulement en masquant des boutons). */
class AuthorizationTest extends TestCase
{
    use CreatesFarmData, RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('flocks.index'))->assertRedirect(route('login'));
    }

    public function test_agent_cannot_access_finances(): void
    {
        [, , $agent] = $this->farmWithUsers();

        $this->actingAs($agent)->get(route('finance.expenses.index'))->assertForbidden();
        $this->actingAs($agent)->post(route('finance.expenses.store'), ['category' => 'feed', 'amount' => 100, 'date' => today()->toDateString()])->assertForbidden();
    }

    public function test_manager_can_access_finances(): void
    {
        [, $manager] = $this->farmWithUsers();

        $this->actingAs($manager)->get(route('finance.expenses.index'))->assertOk();
    }

    public function test_agent_cannot_create_a_flock_or_a_building(): void
    {
        [$farm, , $agent] = $this->farmWithUsers();
        $building = Building::factory()->create(['farm_id' => $farm->id]);

        $this->actingAs($agent)->post(route('flocks.store'), [
            'building_id' => $building->id, 'code' => 'AG-1', 'breed' => 'Cobb', 'purpose' => 'chair',
            'start_date' => today()->toDateString(), 'initial_count' => 100, 'mortality_alert_threshold' => 5,
        ])->assertForbidden();

        $this->actingAs($agent)->post(route('buildings.store'), ['code' => 'Z', 'name' => 'Z', 'capacity' => 10, 'status' => 'active'])->assertForbidden();
    }

    public function test_agent_can_record_consumption_but_not_restock(): void
    {
        [$farm, , $agent] = $this->farmWithUsers();
        $input = Input::factory()->create(['farm_id' => $farm->id, 'quantity_available' => 50]);

        $this->actingAs($agent)->post(route('stock.store'), ['input_id' => $input->id, 'type' => 'consumption', 'quantity' => 5])
            ->assertSessionHasNoErrors();
        $this->assertEquals(45.00, $input->fresh()->quantity_available);

        $this->actingAs($agent)->post(route('stock.store'), ['input_id' => $input->id, 'type' => 'entry', 'quantity' => 100])
            ->assertForbidden();
        $this->assertEquals(45.00, $input->fresh()->quantity_available);
    }

    public function test_stock_form_shows_an_error_instead_of_a_negative_stock(): void
    {
        [$farm, , $agent] = $this->farmWithUsers();
        $input = Input::factory()->create(['farm_id' => $farm->id, 'quantity_available' => 3]);

        $this->actingAs($agent)->from(route('stock.index'))
            ->post(route('stock.store'), ['input_id' => $input->id, 'type' => 'consumption', 'quantity' => 10])
            ->assertSessionHasErrors('quantity');

        $this->assertEquals(3.00, $input->fresh()->quantity_available);
    }

    public function test_only_admin_can_manage_accounts(): void
    {
        [, $manager] = $this->farmWithUsers();
        $admin = User::factory()->admin()->create();

        $this->actingAs($manager)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    public function test_admin_cannot_use_business_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('flocks.index'))->assertForbidden();
    }

    public function test_role_cannot_be_set_through_mass_assignment(): void
    {
        $user = new User(['name' => 'X', 'email' => 'x@test.dev', 'password' => 'secret123', 'role' => 'admin', 'farm_id' => 1]);

        $this->assertNull($user->role);
        $this->assertNull($user->farm_id);
    }

    public function test_login_logout_flow(): void
    {
        [, $manager] = $this->farmWithUsers();

        $this->post('/login', ['email' => $manager->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($manager);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
