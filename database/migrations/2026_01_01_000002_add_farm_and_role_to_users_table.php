<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // farm_id est NULL uniquement pour l'administrateur de la plateforme
            $table->foreignId('farm_id')->nullable()->after('id')->constrained('farms')->nullOnDelete();
            $table->string('role')->default('agent')->after('email'); // admin | manager | agent
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('farm_id');
            $table->dropColumn('role');
        });
    }
};
