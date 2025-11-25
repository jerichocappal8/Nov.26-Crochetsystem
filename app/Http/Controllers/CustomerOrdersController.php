<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class CustomerOrdersController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $canUseOrderReview = Schema::hasColumn('reviews', 'order_id');

        $query = Order::where('customer_id', $user->id)
            ->orderBy('created_at', 'desc');

        $with = ['items.product'];

        if ($canUseOrderReview) {
            $with[] = 'review';
        }

        $orders = $query->with($with)->paginate(12);

        return view('orders.index', compact('orders', 'canUseOrderReview'));
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();
        if (! $user || $order->customer_id !== $user->id) {
            abort(403);
        }

        $with = ['items.product', 'messages'];

        if (Schema::hasColumn('reviews', 'order_id')) {
            $with[] = 'review';
        }

        $order->load($with);

        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Please login to place an order.');
        }

        $validator = Validator::make($request->all(), [
            'name'            => 'required|string|max:191',
            'phone'           => 'required|string|max:32',
            'house_number'    => 'nullable|string|max:100',
            'postal_code'     => 'nullable|string|max:20',
            'street'          => 'required|string|max:191',
            'barangay'        => 'required|string|max:191',
            'city'            => 'required|string|max:191',
            'province'        => 'required|string|max:191',
            'shipping_address'=> 'nullable|string|max:500',
            'payment_method'  => 'required|string|in:gcash,cod',
            'gcash_reference' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        $gcashRef = $data['gcash_reference'] ?? null;
        if ($gcashRef !== null) {
            $gcashRef = trim(strip_tags($gcashRef));
            if ($gcashRef === '') $gcashRef = null;
        }

        $cartItems = $this->getCartItems($request);
        if (empty($cartItems)) {
            return back()->with('error', 'Your cart is empty.')->withInput();
        }

        $items = [];
        foreach ($cartItems as $ci) {
            $productId  = $ci['product_id'] ?? ($ci->product_id ?? null);
            $quantity   = (int) ($ci['quantity'] ?? ($ci->qty ?? 1));
            $priceCents = $ci['price_cents'] ?? ($ci->product->price_cents ?? null);

            if (! $productId || ! $priceCents) {
                return back()->with('error', 'Cart contains an invalid item.')->withInput();
            }

            $items[] = [
                'product_id'  => (int) $productId,
                'quantity'    => max(1, $quantity),
                'price_cents' => (int) $priceCents,
            ];
        }

        DB::beginTransaction();
        try {
            $shippingAddress = $data['shipping_address'] ?? null;
            if (! $shippingAddress) {
                $parts = array_filter([
                    $data['house_number'] ?? null,
                    $data['street'] ?? null,
                    $data['barangay'] ?? null,
                    $data['city'] ?? null,
                    $data['province'] ?? null,
                    $data['postal_code'] ?? null,
                ]);
                $shippingAddress = implode(', ', $parts);
            }

            $order = Order::create([
                'customer_id'      => $request->user()->id ?? null,
                'status'           => Order::PENDING,
                'shipping_address' => $shippingAddress,
                'house_number'     => $data['house_number'] ?? null,
                'street'           => $data['street'] ?? null,
                'barangay'         => $data['barangay'] ?? null,
                'city'             => $data['city'] ?? null,
                'province'         => $data['province'] ?? null,
                'postal_code'      => $data['postal_code'] ?? null,
                'payment_method'   => $data['payment_method'] ?? null,
                'gcash_reference'  => $gcashRef,
                'total_cents'      => 0,
            ]);

            $sum = 0;
            foreach ($items as $it) {
                $sub = (int) $it['price_cents'] * (int) $it['quantity'];
                $sum += $sub;

                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $it['product_id'],
                    'quantity'    => $it['quantity'],
                    'price_cents' => $it['price_cents'],
                ]);
            }

            $order->total_cents = $sum;
            $order->save();

            $this->clearCart($request);

            DB::commit();

            return redirect()->route('orders.completed')->with('success', 'Order placed!');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Checkout failed: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Failed to create order. Please try again later.')->withInput();
        }
    }

    public function completed()
    {
        return view('orders.completed');
    }

    protected function getCartItems(Request $request): array
    {
        $sessionCart = $request->session()->get('cart', []);
        if (! empty($sessionCart)) {
            return array_map(function ($it) {
                if (is_object($it)) $it = (array) $it;
                return [
                    'product_id'  => $it['product_id'] ?? ($it['id'] ?? null),
                    'quantity'    => $it['quantity'] ?? ($it['qty'] ?? 1),
                    'price_cents' => $it['price_cents'] ?? ($it['price'] ?? null),
                    'product'     => $it['product'] ?? null,
                ];
            }, $sessionCart);
        }

        if (class_exists(\App\Models\CartItem::class) && $request->user()) {
            $cartItems = \App\Models\CartItem::with('product')
                ->where('customer_id', $request->user()->id)
                ->get();

            if ($cartItems->isNotEmpty()) {
                return $cartItems->map(function ($ci) {
                    return [
                        'product_id'  => $ci->product_id,
                        'quantity'    => $ci->quantity,
                        'price_cents' => $ci->product->price_cents ?? null,
                        'product'     => $ci->product ?? null,
                    ];
                })->toArray();
            }
        }

        return [];
    }

    protected function clearCart(Request $request): void
    {
        if ($request->session()->has('cart')) {
            $request->session()->forget('cart');
            return;
        }

        if (class_exists(\App\Models\CartItem::class) && $request->user()) {
            \App\Models\CartItem::where('customer_id', $request->user()->id)->delete();
        }
    }
}
