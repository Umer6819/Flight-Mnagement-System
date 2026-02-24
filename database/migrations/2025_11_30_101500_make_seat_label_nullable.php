<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to modify column to nullable to avoid requiring doctrine/dbal
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `passengers` MODIFY `seat_label` VARCHAR(255) NULL");
        } elseif ($driver === 'sqlite') {
            // SQLite: fallback - recreate table (not handled here)
            // For sqlite this migration may be a no-op; recommend running migrations from scratch in sqlite
        } else {
            // Attempt a generic change (may require doctrine/dbal in some environments)
            Schema::table('passengers', function (Blueprint $table) {
                $table->string('seat_label')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `passengers` MODIFY `seat_label` VARCHAR(255) NOT NULL");
        } else {
            Schema::table('passengers', function (Blueprint $table) {
                $table->string('seat_label')->nullable(false)->change();
            });
        }
    }
};
