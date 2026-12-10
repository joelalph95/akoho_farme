<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Expense;
use App\Models\Farm;
use App\Models\Flock;
use App\Models\Input;
use App\Models\Mortality;
use App\Models\Production;
use App\Models\Revenue;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Vaccination;
use App\Models\VaccinationProgram;
use App\Services\VaccinationScheduleService;
use Illuminate\Database\Seeder;

/**
 * Jeu de données de démonstration (mot de passe de tous les comptes : "password").
 * Dates RELATIVES à aujourd'hui : la démo montre toujours des vaccinations en retard / à venir.
 * >>> À PERSONNALISER : changez noms, quantités, scénarios (exigence du cahier des charges). <<<
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Administrateur', 'email' => 'admin@avicole.test']);

        $this->seedFarmA();
        $this->seedFarmB();
    }

    private function seedFarmA(): void
    {
        $farm = Farm::create(['name' => 'Ferme Avicole Les Acacias', 'location' => 'Vallée du Mandrare', 'type' => 'aviculture', 'capacity' => 6500, 'status' => 'active']);

        $manager = User::factory()->manager($farm)->create(['name' => 'Mialy Rakoto', 'email' => 'gerant.acacias@avicole.test']);
        User::factory()->agent($farm)->create(['name' => 'Tojo Andry', 'email' => 'agent.acacias@avicole.test']);
        $farm->forceFill(['manager_id' => $manager->id])->save();

        $p1 = $this->building($farm, 'P1', 'Poulailler Nord', 3000);
        $p2 = $this->building($farm, 'P2', 'Poulailler Sud', 2000);
        $this->building($farm, 'P3', 'Poulailler Est', 1500, 'maintenance');

        // Intrants (stock initial + mouvements tracés)
        $demarrage = $this->input($farm, 'Aliment démarrage', 'feed', 'kg', 1200, 300, 2400);
        $croissance = $this->input($farm, 'Aliment croissance', 'feed', 'kg', 800, 300, 2300);
        $finition = $this->input($farm, 'Aliment finition', 'feed', 'kg', 150, 200, 2200);      // CRITIQUE
        $newcastle = $this->input($farm, 'Vaccin Newcastle (La Sota)', 'vaccine', 'dose', 5000, 1000, 15);
        $gumboro = $this->input($farm, 'Vaccin Gumboro', 'vaccine', 'dose', 3000, 800, 20);
        $bronchite = $this->input($farm, 'Vaccin Bronchite infectieuse', 'vaccine', 'dose', 600, 1000, 18); // CRITIQUE
        $this->input($farm, 'Vitamines (solution)', 'supply', 'litre', 25, 5, 9000);

        // Programme de vaccination PARAMÉTRABLE (exemple pédagogique : à valider par un vétérinaire)
        $program = new VaccinationProgram([
            'name' => 'Programme poulet de chair - exemple', 'is_active' => true,
            'description' => 'Calendrier indicatif lié à l\'âge de la bande. À faire valider par un vétérinaire.',
        ]);
        $program->forceFill(['farm_id' => $farm->id])->save();
        foreach ([[1, 'Bronchite infectieuse', $bronchite], [7, 'Gumboro (1re dose)', $gumboro],
                  [14, 'Newcastle (rappel)', $newcastle], [21, 'Gumboro (rappel)', $gumboro]] as [$age, $name, $input]) {
            $program->steps()->create(['age_days' => $age, 'vaccine_name' => $name, 'input_id' => $input->id]);
        }

        // Bande 1 : 24 jours -> J21 en retard
        $b1 = $this->flock($farm, $p1, 'B-2026-05', 24, 1500, 62, $program);
        // Bande 2 : 4 jours -> J7 "à venir"
        $b2 = $this->flock($farm, $p2, 'B-2026-06', 4, 1200, 8, $program);
        // Bande 3 : clôturée (historique + marge)
        $b3 = $this->flock($farm, $p1, 'B-2026-03', 62, 1000, 41, null, closed: true);

        $schedule = app(VaccinationScheduleService::class);
        $schedule->generateForFlock($b1, $program);
        $schedule->generateForFlock($b2, $program);

        // Bande 1 : J1, J7, J14 réalisées dans les temps ; J21 reste à faire (en retard)
        foreach ($b1->vaccinations()->orderBy('due_date')->get() as $v) {
            if ($v->due_date->lte(today()->subDays(10))) {
                $v->forceFill(['status' => Vaccination::DONE, 'done_at' => $v->due_date, 'quantity_used' => 1500, 'performed_by' => $manager->id])->save();
            }
        }
        // Bande 2 : J1 réalisée
        $b2->vaccinations()->orderBy('due_date')->first()?->forceFill(['status' => Vaccination::DONE, 'done_at' => $b2->start_date->copy()->addDay(), 'quantity_used' => 1200, 'performed_by' => $manager->id])->save();

        // Mortalités
        foreach ([[22, 9, 'Écrasement'], [18, 14, 'Stress thermique'], [12, 21, 'Maladie respiratoire'], [6, 18, 'Cause inconnue']] as [$d, $n, $c]) {
            $this->mortality($farm, $b1, today()->subDays($d), $n, $c);
        }
        $this->mortality($farm, $b2, today()->subDays(2), 8, 'Cause inconnue');
        $this->mortality($farm, $b3, today()->subDays(40), 41, 'Maladie respiratoire');

        // Activités
        $types = ['feeding' => 'Distribution aliment croissance', 'cleaning' => 'Nettoyage des abreuvoirs', 'weighing' => 'Pesée échantillon 30 sujets', 'health' => 'Contrôle sanitaire'];
        $agent = User::where('email', 'agent.acacias@avicole.test')->first();
        $i = 0;
        foreach ([$b1, $b2] as $flock) {
            foreach ($types as $type => $desc) {
                $a = new Activity(['flock_id' => $flock->id, 'type' => $type, 'performed_at' => today()->subDays($i), 'description' => $desc, 'cost' => $type === 'feeding' ? 0 : 5000]);
                $a->forceFill(['farm_id' => $farm->id, 'user_id' => ($i % 2) ? $agent->id : $manager->id])->save();
                $i++;
            }
        }

        // Finances
        $this->expense($farm, $b1, 'feed', 1_850_000, 20, 'Aliment démarrage + croissance');
        $this->expense($farm, $b1, 'treatment', 240_000, 15, 'Vaccins et vitamines');
        $this->expense($farm, $b1, 'labor', 300_000, 10, 'Main-d\'œuvre du mois');
        $this->expense($farm, $b2, 'feed', 620_000, 3, 'Aliment démarrage');
        $this->expense($farm, $b3, 'feed', 2_100_000, 50, 'Aliment complet');
        $this->expense($farm, $b3, 'energy', 180_000, 40, 'Chauffage / électricité');
        $this->revenue($farm, $b3, 'birds', 4_300_000, 5, 'Vente de 959 poulets');
        $this->revenue($farm, null, 'other', 120_000, 8, 'Vente de fientes');

        $p = new Production(['date' => today()->subDays(5), 'kind' => 'weight_kg', 'quantity' => 2650]);
        $p->forceFill(['farm_id' => $farm->id, 'flock_id' => $b3->id, 'user_id' => $manager->id])->save();
    }

    private function seedFarmB(): void
    {
        $farm = Farm::create(['name' => 'Poulailler du Plateau', 'location' => 'Hautes Terres', 'type' => 'aviculture', 'capacity' => 1500, 'status' => 'active']);
        $manager = User::factory()->manager($farm)->create(['name' => 'Faly Ravelo', 'email' => 'gerant.plateau@avicole.test']);
        $farm->forceFill(['manager_id' => $manager->id])->save();

        $b = $this->building($farm, 'A', 'Bâtiment principal', 1500);
        $this->input($farm, 'Aliment complet', 'feed', 'kg', 400, 100, 2300);
        $plt = $this->flock($farm, $b, 'PLT-01', 9, 800, 5, null);
        $this->mortality($farm, $plt, today()->subDays(3), 5, 'Cause inconnue');
        // Donnée volontairement différente : sert à prouver l'isolation entre exploitations
    }

    // ---------- petits helpers de seed (contournent les événements : pas de notifications au seed) ----------

    private function building(Farm $farm, string $code, string $name, int $capacity, string $status = 'active'): Building
    {
        $b = new Building(['code' => $code, 'name' => $name, 'capacity' => $capacity, 'status' => $status, 'location' => $farm->location]);
        $b->forceFill(['farm_id' => $farm->id])->save();

        return $b;
    }

    private function input(Farm $farm, string $name, string $cat, string $unit, float $qty, float $min, float $cost): Input
    {
        $i = new Input(['name' => $name, 'category' => $cat, 'unit' => $unit, 'min_threshold' => $min, 'unit_cost' => $cost]);
        $i->forceFill(['farm_id' => $farm->id, 'quantity_available' => $qty])->save();

        $m = new StockMovement(['type' => 'initial', 'quantity_change' => $qty, 'balance_after' => $qty, 'note' => 'Stock initial']);
        $m->forceFill(['farm_id' => $farm->id, 'input_id' => $i->id])->save();

        return $i;
    }

    private function flock(Farm $farm, Building $b, string $code, int $ageDays, int $initial, int $dead, ?VaccinationProgram $program, bool $closed = false): Flock
    {
        $f = new Flock([
            'building_id' => $b->id, 'vaccination_program_id' => $program?->id, 'code' => $code, 'breed' => 'Cobb 500',
            'purpose' => 'chair', 'start_date' => today()->subDays($ageDays), 'expected_end_date' => today()->subDays($ageDays)->addDays(45),
            'initial_count' => $initial, 'mortality_alert_threshold' => 5,
        ]);
        $f->forceFill([
            'farm_id' => $farm->id, 'current_count' => $initial - $dead,
            'status' => $closed ? Flock::STATUS_CLOSED : Flock::STATUS_ACTIVE,
        ])->save();

        return $f;
    }

    private function mortality(Farm $farm, Flock $flock, $date, int $count, string $cause): void
    {
        $m = new Mortality(['date' => $date, 'count' => $count, 'cause' => $cause]);
        $m->forceFill(['farm_id' => $farm->id, 'flock_id' => $flock->id])->save();
    }

    private function expense(Farm $farm, Flock $flock, string $cat, float $amount, int $daysAgo, string $desc): void
    {
        $e = new Expense(['flock_id' => $flock->id, 'category' => $cat, 'amount' => $amount, 'date' => today()->subDays($daysAgo), 'description' => $desc]);
        $e->forceFill(['farm_id' => $farm->id])->save();
    }

    private function revenue(Farm $farm, ?Flock $flock, string $cat, float $amount, int $daysAgo, string $desc): void
    {
        $r = new Revenue(['flock_id' => $flock?->id, 'category' => $cat, 'amount' => $amount, 'date' => today()->subDays($daysAgo), 'description' => $desc]);
        $r->forceFill(['farm_id' => $farm->id])->save();
    }
}
