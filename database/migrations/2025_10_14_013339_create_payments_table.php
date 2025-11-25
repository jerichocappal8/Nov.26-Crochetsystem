<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $t->decimal('payment_amount', 10, 2)->default(0); // matches your dashboard code
            $t->string('payment_method')->nullable();          // card|gcash|cod|bank
            $t->string('reference_number')->nullable()->index();
            $t->timestamp('payment_date')->nullable();
            $t->string('status')->default('paid');            // paid|refunded|failed
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('payments');
    }
};
