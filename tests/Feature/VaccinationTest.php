<?php

namespace Tests\Feature;

use App\Events\VaccinationOverdue;
use App\Jobs\CheckVaccinationDeadlines;
use App\Models\Flock;
use App\Models\Input;
use App\Models\Vaccination;
use App\Services\FlockService;
use App\Services\VaccinationScheduleService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\Feature\Concerns\CreatesFarmData;
use Tests\TestCase;

class VaccinationTest extends TestCase
{
    use CreatesFarmData, RefreshDatabase;

    public function test_schedule_is_computed_from_the_age_of_the_flock(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $program = $this->programWithSteps($farm, [1, 7, 21]);
        $building = \App\Models\Building::factory()->create(['farm_id' => $farm->id, 'capacity' => 5000]);

        $flock = app(FlockService::class)->open([
            'building_id' => $building->id, 'vaccination_program_id' => $program->id, 'code' => 'T-1',
            'breed' => 'Cobb', 'purpose' => 'chair', 'start_date' => today()->subDays(10)->toDateString(),
            'initial_count' => 1000, 'mortality_alert_threshold' => 5,
        ]);

        $dates = $flock->vaccinations()->orderBy('due_date')->get()->map(fn ($v) => $v->due_date->toDateString())->all();

        $this->assertSame([
            today()->subDays(9)->toDateString(),   // J+1
            today()->subDays(3)->toDateString(),   // J+7
            today()->addDays(11)->toDateString(),  // J+21
        ], $dates);
    }

    public function test_schedule_generation_is_idempotent(): void
    {
        [$farm] = $this->farmWithUsers();
        $flock = Flock::factory()->create(['farm_id' => $farm->id]);
        $program = $this->programWithSteps($farm, [1, 7]);
        $service = app(VaccinationScheduleService::class);

        $this->assertSame(2, $service->generateForFlock($flock, $program));
        $this->assertSame(0, $service->generateForFlock($flock, $program));
    }

    public function test_cannot_vaccinate_too_early_for_the_age_of_the_flock(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $flock = Flock::factory()->create(['farm_id' => $farm->id]);
        $vaccination = Vaccination::factory()->create(['farm_id' => $farm->id, 'flock_id' => $flock->id, 'due_date' => today()->addDays(10)]);

        $this->expectException(DomainException::class);
        app(VaccinationScheduleService::class)->perform($vaccination, $manager, today()->toDateString());
    }

    public function test_performing_a_vaccination_consumes_the_vaccine_stock(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $flock = Flock::factory()->create(['farm_id' => $farm->id]);
        $vaccine = Input::factory()->vaccine()->create(['farm_id' => $farm->id, 'quantity_available' => 1000]);
        $vaccination = Vaccination::factory()->create(['farm_id' => $farm->id, 'flock_id' => $flock->id, 'due_date' => today()]);

        app(VaccinationScheduleService::class)->perform($vaccination, $manager, today()->toDateString(), $vaccine, 400);

        $this->assertSame(Vaccination::DONE, $vaccination->fresh()->status);
        $this->assertEquals(600.00, $vaccine->fresh()->quantity_available);
        $this->assertDatabaseHas('stock_movements', ['input_id' => $vaccine->id, 'flock_id' => $flock->id, 'quantity_change' => -400]);
    }

    /** TRANSACTION : stock insuffisant => la vaccination reste "à faire", aucun mouvement créé. */
    public function test_failed_stock_consumption_rolls_back_the_vaccination(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $flock = Flock::factory()->create(['farm_id' => $farm->id]);
        $vaccine = Input::factory()->vaccine()->create(['farm_id' => $farm->id, 'quantity_available' => 100]);
        $vaccination = Vaccination::factory()->create(['farm_id' => $farm->id, 'flock_id' => $flock->id, 'due_date' => today()]);

        try {
            app(VaccinationScheduleService::class)->perform($vaccination, $manager, today()->toDateString(), $vaccine, 500);
            $this->fail('Exception attendue');
        } catch (DomainException) {
        }

        $this->assertSame(Vaccination::PENDING, $vaccination->fresh()->status);
        $this->assertEquals(100.00, $vaccine->fresh()->quantity_available);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_deadline_job_flags_overdue_vaccinations_and_alerts_only_once(): void
    {
        [$farm] = $this->farmWithUsers();
        $flock = Flock::factory()->create(['farm_id' => $farm->id]);
        $late = Vaccination::factory()->create(['farm_id' => $farm->id, 'flock_id' => $flock->id, 'due_date' => today()->subDay()]);
        Vaccination::factory()->create(['farm_id' => $farm->id, 'flock_id' => $flock->id, 'due_date' => today()->addDays(5), 'vaccine_name' => 'Autre']);
        Event::fake([VaccinationOverdue::class]);

        $this->assertSame(1, (new CheckVaccinationDeadlines())->handle());
        $this->assertSame(0, (new CheckVaccinationDeadlines())->handle()); // pas de doublon

        $this->assertSame(Vaccination::OVERDUE, $late->fresh()->status);
        Event::assertDispatchedTimes(VaccinationOverdue::class, 1);
    }

    public function test_flock_cannot_exceed_building_capacity(): void
    {
        [$farm, $manager] = $this->farmWithUsers();
        $this->actingAs($manager);
        $building = \App\Models\Building::factory()->create(['farm_id' => $farm->id, 'capacity' => 1000]);

        $this->expectException(DomainException::class);
        app(FlockService::class)->open([
            'building_id' => $building->id, 'code' => 'BIG', 'breed' => 'Cobb', 'purpose' => 'chair',
            'start_date' => today()->toDateString(), 'initial_count' => 1500, 'mortality_alert_threshold' => 5,
        ]);
    }
}
