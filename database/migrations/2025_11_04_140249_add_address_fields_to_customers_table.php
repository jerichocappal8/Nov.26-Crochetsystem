<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('customers', function (Blueprint $t) {
            $t->string('house_number')->nullable();
            $t->string('street')->nullable();
            $t->string('barangay')->nullable();
            $t->string('city')->nullable();
            $t->string('province')->nullable();
            $t->string('postal_code')->nullable();
        });
    }

    public function down(): void {
        // if the table doesn't exist, nothing to do
        if (! Schema::hasTable('customers')) {
            return;
        }

        $cols = [
            'house_number',
            'street',
            'barangay',
            'city',
            'province',
            'postal_code',
        ];

        // Drop each column only if it exists. Dropping one-by-one avoids some DB limitations.
        foreach ($cols as $col) {
            if (Schema::hasColumn('customers', $col)) {
                Schema::table('customers', function (Blueprint $t) use ($col) {
                    // on some DB drivers dropping multiple columns at once can fail,
                    // so we drop each column in its own Schema::table call.
                    $t->dropColumn($col);
                });
            }
        }
    }
};
