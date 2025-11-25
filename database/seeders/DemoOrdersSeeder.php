<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Customer;

class DemoOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $customer = Customer::first(); // ok if null; we’ll keep it nullable
        $products = Product::inRandomOrder()->take(10)->get();
        if ($products->isEmpty()) return;

        $statuses = ['pending','paid','shipped','in_transit','canceled'];
        $methods  = ['gcash','card','cod','bank'];

        for ($i = 0; $i < 10; $i++) {
            DB::transaction(function () use ($customer, $products, $statuses, $methods) {
                $order = Order::create([
                    'customer_id'      => $customer?->id,
                    'status'           => Arr::random($statuses),
                    'shipping_address' => 'Sample address',
                    'total_cents'      => 0,
                ]);

                $lineProducts = $products->shuffle()->take(rand(1,3));
                $total = 0;

                foreach ($lineProducts as $p) {
                    $qty   = rand(1,3);
                    $price = (int) $p->price_cents;

                    OrderItem::create([
                        'order_id'    => $order->id,
                        'product_id'  => $p->id,
                        'quantity'    => $qty,
                        'price_cents' => $price,
                    ]);

                    $total += $qty * $price;

                    if ($p->inventory) {
                        $p->inventory->decrement('stock_level', $qty);
                        $p->inventory->update(['status' => $p->inventory->stock_level > 0 ? 'in_stock' : 'out_of_stock']);
                    }
                }

                $order->update(['total_cents' => $total]);

                if ($order->status !== 'canceled') {
                    Payment::create([
                        'order_id'        => $order->id,
                        'payment_amount'  => $total / 100,             // decimal pesos
                        'payment_method'  => Arr::random($methods),
                        'reference_number'=> strtoupper(fake()->bothify('REF-########')),
                        'payment_date'    => now()->subDays(rand(0,7)),
                        'status'          => in_array($order->status, ['pending']) ? 'pending' : 'paid',
                    ]);
                }
            });
        }
    }
}
