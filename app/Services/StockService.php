<?php

namespace App\Services;

use App\Events\StockCritical;
use App\Exceptions\InsufficientStockException;
use App\Models\Expense;
use App\Models\Flock;
use App\Models\Input;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Toute modification de stock passe par ici. Garanties :
 *  - TRANSACTION : mouvement + nouveau stock (+ dépense) sont validés ensemble ou annulés ensemble ;
 *  - CONCURRENCE : lockForUpdate() (verrou pessimiste) sérialise deux sorties simultanées
 *    sur le même intrant : la 2e attend le commit de la 1re puis relit le stock à jour ;
 *  - PAS DE STOCK NÉGATIF : vérifié après le verrou (et par une contrainte CHECK en MySQL).
 */
class StockService
{
    /** Entrée en stock. Si $totalCost est fourni, une dépense est créée dans la même transaction. */
    public function entry(Input $input, float $quantity, User $user, ?float $totalCost = null, ?string $note = null): StockMovement
    {
        $this->assertPositive($quantity);

        return DB::transaction(function () use ($input, $quantity, $user, $totalCost, $note) {
            $movement = $this->apply($input->id, StockMovement::TYPE_ENTRY, $quantity, $user, null, $note);

            if ($totalCost && $totalCost > 0) {
                $expense = new Expense(['category' => $input->category === 'feed' ? 'feed' : 'treatment',
                    'amount' => $totalCost, 'date' => today(), 'description' => 'Achat : ' . $input->name]);
                $expense->farm_id = $input->farm_id;
                $expense->save();
            }

            return $movement;
        });
    }

    /** Stock initial lors de la création d'un intrant. */
    public function initial(Input $input, float $quantity, User $user): StockMovement
    {
        $this->assertPositive($quantity);

        return DB::transaction(fn () => $this->apply($input->id, StockMovement::TYPE_INITIAL, $quantity, $user, null, 'Stock initial'));
    }

    /** Consommation d'un intrant, éventuellement rattachée à une bande. */
    public function consume(Input $input, float $quantity, User $user, ?Flock $flock = null, ?string $note = null, string $type = StockMovement::TYPE_CONSUMPTION): StockMovement
    {
        $this->assertPositive($quantity);

        return DB::transaction(fn () => $this->apply($input->id, $type, -$quantity, $user, $flock?->id, $note));
    }

    /** Ajustement d'inventaire : fixe le stock à une nouvelle valeur (≥ 0). */
    public function adjust(Input $input, float $newQuantity, User $user, ?string $note = null): StockMovement
    {
        if ($newQuantity < 0) {
            throw new InvalidArgumentException('Le stock ne peut pas être négatif.');
        }

        return DB::transaction(function () use ($input, $newQuantity, $user, $note) {
            $locked = Input::query()->lockForUpdate()->findOrFail($input->id);
            $delta = round($newQuantity - (float) $locked->quantity_available, 2);

            return $this->apply($input->id, StockMovement::TYPE_ADJUSTMENT, $delta, $user, null, $note ?: 'Ajustement d\'inventaire');
        });
    }

    /**
     * Applique un mouvement signé. DOIT être appelée dans une transaction.
     */
    private function apply(int $inputId, string $type, float $change, User $user, ?int $flockId, ?string $note): StockMovement
    {
        // Verrou pessimiste : relit la ligne et bloque les autres transactions jusqu'au commit
        $input = Input::query()->lockForUpdate()->findOrFail($inputId);

        $before = (float) $input->quantity_available;
        $after = round($before + $change, 2);

        if ($after < 0) {
            throw new InsufficientStockException($input, abs($change));
        }

        $input->quantity_available = $after;
        $input->save();

        $movement = new StockMovement([
            'type' => $type, 'quantity_change' => $change, 'balance_after' => $after, 'note' => $note,
        ]);
        $movement->forceFill(['farm_id' => $input->farm_id, 'input_id' => $input->id,
            'flock_id' => $flockId, 'user_id' => $user->id])->save();

        // Alerte uniquement au moment où on PASSE sous le seuil (pas à chaque mouvement)
        $threshold = (float) $input->min_threshold;
        if ($before > $threshold && $after <= $threshold) {
            StockCritical::dispatch($input);
        }

        return $movement;
    }

    private function assertPositive(float $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('La quantité doit être strictement positive.');
        }
    }
}
