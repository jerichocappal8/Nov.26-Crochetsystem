<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $t) {
            if (! Schema::hasColumn('reports', 'generated_by')) {
                $t->foreignId('generated_by')->after('id')
                  ->constrained('admins')->cascadeOnDelete();
            }

            if (! Schema::hasColumn('reports', 'report_type')) {
                $t->enum('report_type', ['daily','weekly','monthly'])->default('weekly');
            }

            if (! Schema::hasColumn('reports', 'period_start')) {
                $t->date('period_start')->nullable();
            }

            if (! Schema::hasColumn('reports', 'period_end')) {
                $t->date('period_end')->nullable();
            }

            if (! Schema::hasColumn('reports', 'data')) {
                $t->json('data')->nullable();
            }
        });
    }

    public function down(): void
    {
        // if the reports table doesn't exist, nothing to do
        if (! Schema::hasTable('reports')) {
            return;
        }

        // Safely remove generated_by foreign key & column if present
        if (Schema::hasColumn('reports', 'generated_by')) {
            // try to drop foreign key if exists
            try {
                Schema::table('reports', function (Blueprint $t) {
                    // attempt to drop the foreign; wrapped in try/catch just in case
                    $t->dropForeign(['generated_by']);
                });
            } catch (\Throwable $e) {
                // ignore - foreign key may not exist or name different
            }

            // drop the column if it still exists
            if (Schema::hasColumn('reports', 'generated_by')) {
                Schema::table('reports', function (Blueprint $t) {
                    $t->dropColumn('generated_by');
                });
            }
        }

        // For other columns, drop each only if it exists (one-by-one)
        $otherCols = ['report_type', 'period_start', 'period_end', 'data'];

        foreach ($otherCols as $col) {
            if (Schema::hasColumn('reports', $col)) {
                Schema::table('reports', function (Blueprint $t) use ($col) {
                    $t->dropColumn($col);
                });
            }
        }
    }
};
