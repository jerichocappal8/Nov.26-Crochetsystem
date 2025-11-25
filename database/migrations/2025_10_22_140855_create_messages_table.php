<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->boolean('from_admin')->default(false)->index();
        $table->text('body');
        $table->timestamps();
        $table->index('created_at');
    });
}
public function down()
{
    Schema::dropIfExists('messages');
}

};
