<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentMethodsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This creates two basic methods: gcash and cod.
     * If you already use a dedicated table for payment_methods, adapt accordingly.
     */
    public function run()
    {
        if (\Schema::hasTable('payment_methods')) {
            DB::table('payment_methods')->updateOrInsert(
                ['key' => 'gcash'],
                [
                    'name' => 'Gcash',
                    'qr_path' => null,
                    'active' => true,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );

            DB::table('payment_methods')->updateOrInsert(
                ['key' => 'cod'],
                [
                    'name' => 'Cash on Delivery',
                    'qr_path' => null,
                    'active' => true,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}
