<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->string('house_number')->nullable();
            $t->string('street')->nullable();
            $t->string('barangay')->nullable();
            $t->string('city')->nullable();
            $t->string('province')->nullable();
            $t->string('postal_code')->nullable();
        });
    }

    public function down(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn([
                'house_number',
                'street',
                'barangay',
                'city',
                'province',
                'postal_code',
            ]);
        });
    }
};