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
    Schema::create('inventory', function (Blueprint $table) {
        $table->id();                               // id (BIGINT AI)
        $table->foreignId('product_id')             // product_id FK
              ->constrained('products')
              ->cascadeOnDelete();
        $table->integer('stock_level')->default(0);
        $table->enum('status', ['in_stock','low','out_of_stock'])
              ->default('out_of_stock');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
