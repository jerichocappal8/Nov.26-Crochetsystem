<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition(): array
    {
        $stock = $this->faker->numberBetween(0, 50);

        return [
            'product_id'  => Product::factory(),
            'stock_level' => $stock,
            'status'      => $stock > 0 ? 'in_stock' : 'out_of_stock',
        ];
    }
}
