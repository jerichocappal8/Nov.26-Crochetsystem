<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure table exists first (if not, nothing to do)
        if (! Schema::hasTable('customers')) {
            return;
        }

        // Add each column only if it doesn't already exist
        if (! Schema::hasColumn('customers', 'first_name')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('first_name')->after('id');
            });
        }

        if (! Schema::hasColumn('customers', 'middle_name')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('middle_name')->nullable()->after('first_name');
            });
        }

        if (! Schema::hasColumn('customers', 'last_name')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('last_name')->after('middle_name');
            });
        }

        if (! Schema::hasColumn('customers', 'province_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unsignedBigInteger('province_id')->nullable()->after('email');
            });
        }

        if (! Schema::hasColumn('customers', 'city_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unsignedBigInteger('city_id')->nullable()->after('province_id');
            });
        }

        if (! Schema::hasColumn('customers', 'barangay_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unsignedBigInteger('barangay_id')->nullable()->after('city_id');
            });
        }

        if (! Schema::hasColumn('customers', 'house_number')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('house_number')->nullable()->after('barangay_id');
            });
        }

        if (! Schema::hasColumn('customers', 'street')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('street')->nullable()->after('house_number');
            });
        }

        if (! Schema::hasColumn('customers', 'postal_code')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('postal_code')->nullable()->after('street');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('customers')) {
            return;
        }

        // Drop only the columns that actually exist (safe)
        Schema::table('customers', function (Blueprint $table) {
            if (Schema::hasColumn('customers', 'first_name')) {
                $table->dropColumn('first_name');
            }
            if (Schema::hasColumn('customers', 'middle_name')) {
                $table->dropColumn('middle_name');
            }
            if (Schema::hasColumn('customers', 'last_name')) {
                $table->dropColumn('last_name');
            }
            if (Schema::hasColumn('customers', 'province_id')) {
                $table->dropColumn('province_id');
            }
            if (Schema::hasColumn('customers', 'city_id')) {
                $table->dropColumn('city_id');
            }
            if (Schema::hasColumn('customers', 'barangay_id')) {
                $table->dropColumn('barangay_id');
            }
            if (Schema::hasColumn('customers', 'house_number')) {
                $table->dropColumn('house_number');
            }
            if (Schema::hasColumn('customers', 'street')) {
                $table->dropColumn('street');
            }
            if (Schema::hasColumn('customers', 'postal_code')) {
                $table->dropColumn('postal_code');
            }
        });
    }
};
