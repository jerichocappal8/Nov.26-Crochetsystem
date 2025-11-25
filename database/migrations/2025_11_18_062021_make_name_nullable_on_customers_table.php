<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Changing column attributes requires doctrine/dbal if you use ->change()
        // We'll do a raw SQL ALTER to avoid depending on doctrine in case you don't have it.
        Schema::table('customers', function (Blueprint $table) {
            // If you prefer using change(), install doctrine/dbal:
            // composer require doctrine/dbal
        });

        // Raw SQL to make 'name' nullable
        DB::statement("ALTER TABLE `customers` MODIFY `name` VARCHAR(255) NULL");
    }

    public function down(): void
    {
        // Make it NOT NULL again (use with caution — revert only if you have default values)
        DB::statement("ALTER TABLE `customers` MODIFY `name` VARCHAR(255) NOT NULL");
    }
};
