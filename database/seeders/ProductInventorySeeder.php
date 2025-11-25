<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inventory;

class ProductInventorySeeder extends Seeder
{
    public function run(): void
    {
        // Each Inventory row will auto-create a Product via the factory above
        Inventory::factory()->count(10)->create();
    }
}
