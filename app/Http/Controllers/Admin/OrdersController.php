<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrdersController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));

        $orders = Order::query()
            ->with(['customer:id,name'])
            ->when($q, function ($qq) use ($q) {
                $qq->where(fn($w) =>
                    $w->where('id', (int) $q)
                      ->orWhere('status', 'like', "%$q%")
                      ->orWhere('gcash_reference', 'like', "%$q%")
                      ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%$q%"))
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'q' => $q]);
    }

    public function show(Order $order)
    {
        // ⬇️ added messages.images so admin chat gets the images too
        $order->load(['customer', 'items', 'payment', 'messages.images']);

        $statuses = [
            Order::PENDING    => 'Pending',
            Order::PAID       => 'Paid',
            Order::SHIPPED    => 'Shipped',
            Order::IN_TRANSIT => 'In transit',
            Order::COMPLETED  => 'Completed',
            Order::CANCELED   => 'Canceled',
        ];

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    /**
     * Create an order (API-friendly). Accepts payment_method and gcash_reference.
     */
    public function create(Request $request)
    {
        $data = $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'status'           => 'required|in:' . implode(',', [
                Order::PENDING,
                Order::PAID,
                Order::SHIPPED,
                Order::COMPLETED,
                Order::IN_TRANSIT,
                Order::CANCELED,
            ]),
            'shipping_address' => 'required|string|max:255',
            'total_cents'      => 'required|integer|min:0',

            'payment_method'   => ['nullable', 'string', 'max:50'],
            'gcash_reference'  => ['nullable', 'string', 'max:255'],
        ]);

        $gcashRef = $data['gcash_reference'] ?? null;
        if ($gcashRef !== null) {
            $gcashRef = trim(strip_tags($gcashRef));
            if ($gcashRef === '') {
                $gcashRef = null;
            }
        }

        $payload = [
            'customer_id'      => $data['customer_id'],
            'status'           => $data['status'],
            'shipping_address' => $data['shipping_address'],
            'total_cents'      => $data['total_cents'],
            'payment_method'   => $data['payment_method'] ?? null,
            'gcash_reference'  => $gcashRef,
        ];

        $order = Order::create($payload);

        return response()->json(['order' => $order], 201);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    Order::PENDING,
                    Order::PAID,
                    Order::SHIPPED,
                    Order::IN_TRANSIT,
                    Order::COMPLETED,
                    Order::CANCELED,
                ]),
            ],
        ]);

        $wasPaid = ($order->status === Order::PAID);

        $order->status = $data['status'];

        // treat both PAID and COMPLETED as "now paid"
        $nowPaid = in_array($order->status, [Order::PAID, Order::COMPLETED], true);

        if (!$wasPaid && $nowPaid) {
            if ($order->isFillable('paid_at')) {
                $order->paid_at = now();
            }
            if (method_exists($order, 'recalcTotals')) {
                $order->recalcTotals();
            }
        }

        $order->save();

        return back();
    }
}
