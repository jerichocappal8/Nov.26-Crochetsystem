<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColorFieldsToCartAndOrderItems extends Migration
{
    public function up()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            if (!Schema::hasColumn('cart_items', 'color')) {
                $table->string('color')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('cart_items', 'color_id')) {
                $table->unsignedBigInteger('color_id')->nullable()->after('color');
            }
            if (!Schema::hasColumn('cart_items', 'color_hex')) {
                $table->string('color_hex', 24)->nullable()->after('color_id');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'color')) {
                $table->string('color')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('order_items', 'color_id')) {
                $table->unsignedBigInteger('color_id')->nullable()->after('color');
            }
            if (!Schema::hasColumn('order_items', 'color_hex')) {
                $table->string('color_hex', 24)->nullable()->after('color_id');
            }
        });
    }

    public function down()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropColumn(['color_hex', 'color_id', 'color']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['color_hex', 'color_id', 'color']);
        });
    }
}

