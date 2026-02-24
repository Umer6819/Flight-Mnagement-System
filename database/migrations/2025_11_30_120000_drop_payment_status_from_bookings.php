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
        // Use raw SQL for MySQL to drop the column without requiring doctrine/dbal
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            // Guard: only drop if column exists
            $has = DB::select("SHOW COLUMNS FROM `bookings` LIKE 'payment_status'");
            if (!empty($has)) {
                DB::statement('ALTER TABLE `bookings` DROP COLUMN `payment_status`');
            }
        } else {
            // Generic attempt (may require doctrine/dbal)
            if (Schema::hasColumn('bookings', 'payment_status')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->dropColumn('payment_status');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate column as enum('pending','paid') default 'pending'
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `bookings` ADD `payment_status` ENUM('pending','paid') NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('bookings', function (Blueprint $table) {
                $table->enum('payment_status', ['pending', 'paid'])->default('pending');
            });
        }
    }
};
