<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notifications') && ! Schema::hasColumn('notifications', 'disaster_id')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->foreignId('disaster_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('disasters')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
                $table->index('disaster_id');
            });
        }

        if (! Schema::hasTable('notification_reads')) {
            Schema::create('notification_reads', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('notification_id')
                    ->constrained('notifications')
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->timestamp('read_at')->useCurrent();

                $table->unique(['notification_id', 'user_id']);
                $table->index('user_id');
            });
        }

        if (Schema::hasTable('users')) {
            DB::table('users')->where('role', 'users')->update(['role' => 'user']);

            $driver = DB::connection()->getDriverName();
            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'user'");
                DB::statement('ALTER TABLE users MODIFY profile_photo MEDIUMBLOB NULL');
            } elseif ($driver === 'pgsql') {
                DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT 'user'");
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_reads');

        if (Schema::hasTable('notifications') && Schema::hasColumn('notifications', 'disaster_id')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->dropForeign(['disaster_id']);
                $table->dropIndex(['disaster_id']);
                $table->dropColumn('disaster_id');
            });
        }
    }
};
