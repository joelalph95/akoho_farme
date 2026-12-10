<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('building_id')->constrained()->restrictOnDelete();
            $table->foreignId('vaccination_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code');
            $table->string('breed');
            $table->string('purpose')->default('chair');          // chair | ponte
            $table->date('start_date');                           // date de mise en place = âge 0
            $table->date('expected_end_date')->nullable();
            $table->unsignedInteger('initial_count');
            $table->unsignedInteger('current_count');
            $table->string('status')->default('active');          // active | closed
            $table->decimal('mortality_alert_threshold', 5, 2)->default(5); // % (module personnel)
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['farm_id', 'code']);
            $table->index(['farm_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flocks');
    }
};
