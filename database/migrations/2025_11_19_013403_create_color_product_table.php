<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('color_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('color_id')->constrained()->cascadeOnDelete();
            $table->integer('stock')->default(0);         // per-color stock if needed
            $table->string('sku')->nullable();            // optional SKU per color
            $table->timestamps();

            $table->unique(['product_id','color_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('color_product');
    }
};
