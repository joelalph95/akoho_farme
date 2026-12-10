<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flock_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_step_id')->nullable()->constrained('vaccination_program_steps')->nullOnDelete();
            $table->string('vaccine_name');
            $table->date('due_date');                              // = start_date + age_days
            $table->string('status')->default('pending');          // pending | overdue | done
            $table->timestamp('overdue_notified_at')->nullable();  // évite les alertes en double
            $table->date('done_at')->nullable();
            $table->foreignId('input_id')->nullable()->constrained('inputs')->nullOnDelete();
            $table->decimal('quantity_used', 12, 2)->nullable();
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['flock_id', 'program_step_id']);
            $table->index(['farm_id', 'status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};
