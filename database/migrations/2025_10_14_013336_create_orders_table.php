<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('customer_id')->nullable()->index(); // keep nullable if customers not ready
            $t->string('status')->default('pending')->index();          // pending|paid|shipped|in_transit|canceled
            $t->text('shipping_address')->nullable();
            $t->integer('total_cents')->default(0);                     // total in cents
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('orders');
    }
};

