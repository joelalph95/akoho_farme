<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category');                                   // feed | vaccine | medicine | supply
            $table->string('unit', 20);                                   // kg, dose, sac, litre...
            $table->decimal('quantity_available', 12, 2)->default(0);
            $table->decimal('min_threshold', 12, 2)->default(0);          // seuil d'alerte
            $table->decimal('unit_cost', 12, 2)->nullable();
            $table->timestamps();

            $table->unique(['farm_id', 'name']);
        });

        // Dernier rempart contre un stock négatif (en plus du verrou applicatif)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE inputs ADD CONSTRAINT chk_inputs_qty_positive CHECK (quantity_available >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inputs');
    }
};
