<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddGcashReferenceToOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // If payment_method exists, use after; otherwise just add the column
            if (Schema::hasColumn('orders', 'payment_method')) {
                $table->string('gcash_reference')->nullable()->after('payment_method');
            } else {
                $table->string('gcash_reference')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'gcash_reference')) {
                $table->dropColumn('gcash_reference');
            }
        });
    }
}
