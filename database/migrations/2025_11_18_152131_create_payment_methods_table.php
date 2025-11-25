<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();          // e.g. gcash, cod
            $table->string('name');                   // Display name
            $table->string('qr_path')->nullable();    // Gcash QR image path
            $table->boolean('active')->default(true); // Enable/disable payment method
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
