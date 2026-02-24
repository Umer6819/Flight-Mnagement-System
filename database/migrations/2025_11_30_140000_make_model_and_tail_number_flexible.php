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
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `airplanes` MODIFY `model` VARCHAR(255) DEFAULT 'Unknown'");
            DB::statement("ALTER TABLE `airplanes` MODIFY `tail_number` INT NULL");
        } else {
            Schema::table('airplanes', function (Blueprint $table) {
                $table->string('model')->default('Unknown')->change();
                $table->integer('tail_number')->nullable()->change();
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
            DB::statement("ALTER TABLE `airplanes` MODIFY `model` VARCHAR(255) NOT NULL");
            DB::statement("ALTER TABLE `airplanes` MODIFY `tail_number` INT NOT NULL UNIQUE");
        } else {
            Schema::table('airplanes', function (Blueprint $table) {
                $table->string('model')->nullable(false)->change();
                $table->integer('tail_number')->nullable(false)->unique()->change();
            });
        }
    }
};
