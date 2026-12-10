<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccination_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('validated_by')->nullable();   // vétérinaire ayant validé le programme
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('vaccination_program_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vaccination_program_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('age_days');      // âge de la bande (en jours) auquel vacciner
            $table->string('vaccine_name');
            $table->foreignId('input_id')->nullable()->constrained('inputs')->nullOnDelete();
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['vaccination_program_id', 'age_days', 'vaccine_name'], 'program_step_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccination_program_steps');
        Schema::dropIfExists('vaccination_programs');
    }
};
