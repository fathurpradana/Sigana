<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('water_level_reports')) {
            return;
        }

        Schema::create('water_level_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('disaster_id')->nullable()->constrained('disasters')->nullOnDelete();
            $table->string('location_name', 255)->nullable();
            $table->decimal('water_level_cm', 8, 2);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('notes', 500)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->string('photo_mime_type', 50)->nullable();
            $table->string('measurement_confidence', 20)->nullable();
            $table->string('measurement_reference', 255)->nullable();
            $table->string('verification_status', 20)->default('Menunggu');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('measured_at');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['verification_status', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_level_reports');
    }
};
