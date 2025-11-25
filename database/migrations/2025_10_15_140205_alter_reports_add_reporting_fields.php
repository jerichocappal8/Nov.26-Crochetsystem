<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add columns only if they don't already exist
        if (!Schema::hasColumn('reports', 'report_type')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('report_type')->after('id');
            });
        }
        if (!Schema::hasColumn('reports', 'period_start')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->date('period_start')->nullable()->after('report_type');
            });
        }
        if (!Schema::hasColumn('reports', 'period_end')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->date('period_end')->nullable()->after('period_start');
            });
        }
        if (!Schema::hasColumn('reports', 'data')) {
            Schema::table('reports', function (Blueprint $table) {
                // Use JSON if your MySQL >= 5.7; otherwise change to longText
                $table->json('data')->nullable()->after('period_end');
            });
        }
        if (!Schema::hasColumn('reports', 'generated_by')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->unsignedBigInteger('generated_by')->nullable()->after('data');
                // optional FK to admins table:
                // $table->foreign('generated_by')->references('id')->on('admins')->nullOnDelete();
            });
        }
        // ensure timestamps exist
        if (!Schema::hasColumn('reports', 'created_at')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Drop in reverse (guard with hasColumn to be safe)
            if (Schema::hasColumn('reports','generated_by')) $table->dropColumn('generated_by');
            if (Schema::hasColumn('reports','data')) $table->dropColumn('data');
            if (Schema::hasColumn('reports','period_end')) $table->dropColumn('period_end');
            if (Schema::hasColumn('reports','period_start')) $table->dropColumn('period_start');
            if (Schema::hasColumn('reports','report_type')) $table->dropColumn('report_type');
            if (Schema::hasColumn('reports','created_at')) $table->dropTimestamps();
        });
    }
};
