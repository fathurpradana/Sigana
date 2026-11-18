<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('evacuation_points') || Schema::hasColumn('evacuation_points', 'disaster_id')) {
            return;
        }

        Schema::table('evacuation_points', function (Blueprint $table) {
            $table->foreignId('disaster_id')->nullable()->constrained('disasters')->nullOnDelete();
            $table->index('disaster_id');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('evacuation_points') || ! Schema::hasColumn('evacuation_points', 'disaster_id')) {
            return;
        }

        Schema::table('evacuation_points', function (Blueprint $table) {
            $table->dropForeign(['disaster_id']);
            $table->dropIndex(['disaster_id']);
            $table->dropColumn('disaster_id');
        });
    }
};
