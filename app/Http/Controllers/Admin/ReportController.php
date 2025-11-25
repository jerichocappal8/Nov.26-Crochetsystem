<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->paginate(10);
        return view('admin.reports.index', compact('reports'));
    }

    public function generate(Request $req)
    {
        $type = $req->input('type', 'weekly');

        [$start, $end] = match ($type) {
            'daily'   => [now()->startOfDay(),   now()->endOfDay()],
            'monthly' => [now()->startOfMonth(), now()->endOfMonth()],
            default   => [now()->startOfWeek(),  now()->endOfWeek()],
        };

        // ✅ ONLY PAID (and COMPLETED if you want)
        $validStatuses = [Order::PAID, Order::COMPLETED];

        // Orders that are paid only
        $ordersQ = Order::whereBetween('created_at', [$start, $end])
            ->whereIn('status', $validStatuses);

        // ✅ Top products ONLY from PAID orders
        $topRaw = OrderItem::whereIn('order_id', function ($q) use ($start, $end, $validStatuses) {
                $q->select('id')
                  ->from('orders')
                  ->whereBetween('created_at', [$start, $end])
                  ->whereIn('status', $validStatuses);
            })
            ->selectRaw('product_id, SUM(quantity) as units, SUM(quantity * price_cents) as revenue_cents')
            ->groupBy('product_id')
            ->orderByDesc('units')
            ->limit(3)
            ->get();

        // Fetch product names in one query
        $productIds = $topRaw->pluck('product_id')->filter()->unique()->all();
        $products = Product::whereIn('id', $productIds)->pluck('name', 'id');

        $top = $topRaw->map(function ($r) use ($products) {
            return [
                'product' => $products->get($r->product_id) ?? 'Unknown',
                'units'   => (int) $r->units,
                'revenue' => ((int) $r->revenue_cents) / 100,
            ];
        });

        // ✅ Payments from PAID orders only
        $paymentsCents = Payment::whereIn('order_id', function ($q) use ($start, $end, $validStatuses) {
                $q->select('id')
                  ->from('orders')
                  ->whereBetween('created_at', [$start, $end])
                  ->whereIn('status', $validStatuses);
            })
            ->sum('payment_amount');

        $paymentsPesos = ((int)$paymentsCents) / 100;

        Report::create([
            'generated_by' => auth('admin')->id(),
            'report_type'  => $type,
            'period_start' => $start->toDateString(),
            'period_end'   => $end->toDateString(),
            'data'         => [
                'orders_count' => $ordersQ->count(),
                'revenue'      => (float) $paymentsPesos,
                'top_products' => $top,
            ],
        ]);

        return back();
    }
}
