<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('evacuation_points')) {
            return;
        }

        Schema::create('evacuation_points', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('address', 255);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->integer('capacity')->nullable();
            $table->string('hazard_type', 20)->default('keduanya');
            $table->string('source', 255);
            $table->boolean('is_active')->default(true);
            $table->date('verified_at');
            $table->timestamps();

            $table->index(['is_active', 'hazard_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evacuation_points');
    }
};
