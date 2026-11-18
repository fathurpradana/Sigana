<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('family_safe_checks')) {
            return;
        }

        Schema::create('family_safe_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('disaster_id')->nullable()->constrained('disasters')->nullOnDelete();
            $table->string('status', 24);
            $table->string('message', 500)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->char('share_token_hash', 64)->nullable()->unique();
            $table->timestamp('checked_at');
            $table->timestamp('share_expires_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'checked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_safe_checks');
    }
};
