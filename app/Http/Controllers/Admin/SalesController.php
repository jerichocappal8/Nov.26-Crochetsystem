<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SalesController extends Controller
{
    /**
     * Display sales summary and top products sold.
     */
    public function index(Request $request)
    {
        // statuses that are treated as paid
        $paidStatuses = [Order::PAID, Order::COMPLETED];

        // Total Sales = sum of PAID + COMPLETED orders
        $totalSales = $this->totalSalesPaid();

        // Orders count = ONLY PAID + COMPLETED orders
        $ordersCount = Order::whereIn('status', $paidStatuses)->count();

        // Products Sold = only from PAID + COMPLETED orders
        $productsSold = OrderItem::whereIn('order_id', function ($q) use ($paidStatuses) {
                $q->select('id')
                  ->from('orders')
                  ->whereIn('status', $paidStatuses);
            })
            ->selectRaw('product_id, SUM(quantity) as units, SUM(quantity*price_cents) as revenue_cents')
            ->groupBy('product_id')
            ->orderByDesc('units')
            ->take(10)
            ->get()
            ->map(function ($row) {
                $p = Product::find($row->product_id, ['id','name','sku']);
                return [
                    'name'          => $p?->name ?? '—',
                    'sku'           => $p?->sku ?? '—',
                    'units'         => (int) $row->units,
                    'revenue_cents' => (int) ($row->revenue_cents ?? 0),
                ];
            });

        return view('admin.sales.index', compact('totalSales', 'ordersCount', 'productsSold'));
    }

    /**
     * Calculate total sales amount (PAID + COMPLETED orders).
     * Returns float in PESOS.
     */
    private function totalSalesPaid(): float
    {
        if (!Schema::hasTable('orders')) return 0.0;

        // Treat PAID and COMPLETED as paid
        $q = Order::whereIn('status', [Order::PAID, Order::COMPLETED]);

        if (Schema::hasColumn('orders', 'total_cents')) {
            // total_cents -> convert to pesos
            return (float) $q->sum('total_cents') / 100;
        }
        if (Schema::hasColumn('orders', 'total')) {
            // already in pesos
            return (float) $q->sum('total');
        }
        return 0.0;
    }
}
