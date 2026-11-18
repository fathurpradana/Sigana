<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('family_safe_checks') || Schema::hasColumn('family_safe_checks', 'share_expires_at')) {
            return;
        }

        Schema::table('family_safe_checks', function (Blueprint $table): void {
            $table->timestamp('share_expires_at')->nullable();
        });

        DB::table('family_safe_checks')
            ->whereNotNull('share_token_hash')
            ->whereNull('share_expires_at')
            ->orderBy('id')
            ->chunkById(200, function ($checks): void {
                foreach ($checks as $check) {
                    DB::table('family_safe_checks')->where('id', $check->id)->update([
                        'share_expires_at' => Carbon::parse($check->checked_at)->addDay(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        if (Schema::hasTable('family_safe_checks') && Schema::hasColumn('family_safe_checks', 'share_expires_at')) {
            Schema::table('family_safe_checks', function (Blueprint $table): void {
                $table->dropColumn('share_expires_at');
            });
        }
    }
};
