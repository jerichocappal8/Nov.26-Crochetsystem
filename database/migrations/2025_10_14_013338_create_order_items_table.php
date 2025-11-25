<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $t) {
                $t->id();
                $t->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $t->foreignId('product_id')->constrained('products')->restrictOnDelete();
                $t->integer('quantity')->default(1);
                $t->integer('price_cents');
                $t->timestamps();
                $t->index(['order_id','product_id']);
            });
        }
    }
    public function down(): void {
        Schema::dropIfExists('order_items');
    }
};
