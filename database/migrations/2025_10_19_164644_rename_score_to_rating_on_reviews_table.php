<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('reviews', 'score') && !Schema::hasColumn('reviews', 'rating')) {
            Schema::table('reviews', function (Blueprint $t) {
                $t->renameColumn('score', 'rating');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reviews', 'rating') && !Schema::hasColumn('reviews', 'score')) {
            Schema::table('reviews', function (Blueprint $t) {
                $t->renameColumn('rating', 'score');
            });
        }
    }
};
