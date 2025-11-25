<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rating_photos', function (Blueprint $table) {
            $table->id();

            // link to the `reviews` table
            $table->foreignId('review_id')
                  ->constrained('reviews')   // table name
                  ->cascadeOnDelete();

            $table->string('file_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rating_photos');
    }
};
