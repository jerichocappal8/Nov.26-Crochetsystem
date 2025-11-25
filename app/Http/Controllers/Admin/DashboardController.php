<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Stock Monitoring
        $stock = Inventory::with('product:id,name')
            ->orderBy('stock_level')->take(10)
            ->get(['id','product_id','stock_level'])
            ->map(fn($inv) => [
                'name' => optional($inv->product)->name ?? '—',
                'left' => (int) $inv->stock_level,
            ]);

        // Total Sales = sum of PAID + COMPLETED orders
        $totalSales = $this->totalSalesPaid();

        // Pending Deliveries
        $pendingDeliveries = Order::whereIn('status', ['pending','in_transit'])
            ->latest()->take(5)->get(['id','status'])
            ->map(fn($o) => [
                'order'  => '#'.$o->id,
                'status' => ucfirst(str_replace('_',' ', $o->status)),
            ]);

        // Recent Orders
        $recentOrders = Order::with('customer:id,name')
            ->latest()->take(5)->get(['id','customer_id','status','created_at'])
            ->map(fn($o) => [
                'id'     => $o->id,
                'name'   => optional($o->customer)->name ?? '—',
                'status' => ucfirst(str_replace('_',' ', $o->status)),
                'date'   => $o->created_at?->toFormattedDateString() ?? '—',
            ]);

        // Products Sold (ONLY from PAID + COMPLETED orders)
        $paidStatuses = [Order::PAID, Order::COMPLETED];

        $productsSold = OrderItem::whereIn('order_id', function ($q) use ($paidStatuses) {
                $q->select('id')
                  ->from('orders')
                  ->whereIn('status', $paidStatuses);
            })
            ->selectRaw('product_id, SUM(quantity) as units, SUM(quantity*price_cents) as revenue_cents')
            ->groupBy('product_id')
            ->orderByDesc('units')
            ->take(5)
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

        $latestReports = Schema::hasTable('reports')
            ? Report::latest()->take(5)->get()
            : collect();

        // Customer Ratings
        if (Schema::hasTable('reviews')) {
            $avgFloat = (float)(
                Schema::hasColumn('reviews','rating') ? Review::avg('rating') : Review::avg('score')
            );
            $avgInt = (int) round($avgFloat ?: 0);

            $latest = Review::with(['customer:id,name','product:id,name'])->latest()->first();
            $latestScore = (int) ($latest?->rating ?? $latest?->score ?? 0);

            $rating = [
                'name'    => optional($latest?->customer)->name ?? '—',
                'product' => optional($latest?->product)->name ?? '—',
                'score'   => $latestScore,
                'review'  => $latest?->comment ?? 'No reviews yet.',
                'avg'     => $avgInt,
            ];
        } else {
            $rating = [
                'name'    => '—',
                'product' => '—',
                'score'   => 0,
                'review'  => 'No reviews table.',
                'avg'     => 0,
            ];
        }

        return view('admin.dashboard', compact(
            'stock',
            'totalSales',
            'pendingDeliveries',
            'recentOrders',
            'productsSold',
            'latestReports',
            'rating'
        ));
    }

    private function totalSalesPaid(): float
    {
        if (!Schema::hasTable('orders')) return 0.0;

        // Count both PAID and COMPLETED as "paid"
        $q = Order::whereIn('status', [Order::PAID, Order::COMPLETED]);

        if (Schema::hasColumn('orders', 'total_cents')) {
            return (float) $q->sum('total_cents') / 100;
        }
        if (Schema::hasColumn('orders', 'total')) {
            return (float) $q->sum('total');
        }
        return 0.0;
    }
}
