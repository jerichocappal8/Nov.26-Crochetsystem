<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Add the column only if it doesn't already exist.
            if (! Schema::hasColumn('orders', 'payment_method')) {
                // Use simple add (no ->after) to avoid position dependency problems.
                $table->string('payment_method')->nullable()->after('gcash_reference');
                // If you prefer to avoid after() entirely, use:
                // $table->string('payment_method')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
        });
    }
};
