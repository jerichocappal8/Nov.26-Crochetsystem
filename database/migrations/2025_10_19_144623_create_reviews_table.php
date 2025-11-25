<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $t) {
                $t->id();
                $t->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $t->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
                $t->tinyInteger('rating');              // 1..5
                $t->text('comment')->nullable();
                $t->timestamps();
                $t->index(['product_id','customer_id','rating']);
            });
        }
    }
    public function down(): void {
        Schema::dropIfExists('reviews');
    }
};
