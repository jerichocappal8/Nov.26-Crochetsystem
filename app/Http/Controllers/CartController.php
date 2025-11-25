<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Customer;
use App\Models\City;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /* =====================
       HELPER: shipping fee
    ====================== */
    private function calculateShippingFeeCents(?int $cityId, string $shippingType): int
    {
        if ($shippingType !== 'delivery' || ! $cityId) {
            return 0;
        }

        $city = City::find($cityId);
        if (! $city) {
            return 0;
        }

        // flat fee per city, in CENTS
        $shippingRates = [
            'Binalonan'      => 2000,
            'Laoac'          => 2000,
            'Manaoag'        => 3000,
            'Pozorrubio'     => 3000,
            'Urdaneta City'  => 3000,
            'Villasis'       => 4000,
            'Asingan'        => 4000,
            'Rosales'        => 4000,
        ];

        return $shippingRates[$city->name] ?? 0;
    }

    /* =====================
       ADD TO CART
    ====================== */
    public function addToCart(Request $request)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'color'      => 'required|string',
            'color_id'   => 'nullable|integer|exists:colors,id',
            'color_hex'  => 'nullable|string',
            'buy_now'    => 'nullable|boolean',
        ]);

        $user    = auth()->user();
        $product = Product::with('inventory')->findOrFail($request->product_id);

        // ---- STOCK CHECK ----
        $stock = optional($product->inventory)->stock_level ?? 0;
        if ($stock <= 0) {
            return back()->with('error', 'This product is out of stock.');
        }

        // Find an existing cart item that matches product + color
        $cartItem = CartItem::where('customer_id', $user->id)
            ->where('product_id', $product->id)
            ->where(function ($q) use ($request) {
                if ($request->filled('color_id')) {
                    $q->where('color_id', $request->color_id);
                } else {
                    $q->where('color', $request->color);
                }
            })
            ->first();

        $requestedQty = (int) $request->quantity;

        if (! $cartItem) {
            // new cart item – cap quantity by stock
            $finalQty = min($requestedQty, $stock);

            if ($finalQty <= 0) {
                return back()->with('error', 'Not enough stock for this product.');
            }

            $cartItem = CartItem::create([
                'customer_id' => $user->id,
                'product_id'  => $product->id,
                'quantity'    => $finalQty,
                'color'       => $request->color,
                'color_id'    => $request->filled('color_id') ? (int) $request->color_id : null,
                'color_hex'   => $request->color_hex ?: null,
            ]);
        } else {
            // existing item – add but do not exceed stock
            $newQty   = $cartItem->quantity + $requestedQty;
            $finalQty = min($newQty, $stock);

            if ($finalQty <= 0) {
                return back()->with('error', 'Not enough stock for this product.');
            }

            $cartItem->quantity  = $finalQty;
            $cartItem->color     = $request->color ?? $cartItem->color;
            $cartItem->color_id  = $request->filled('color_id') ? (int) $request->color_id : $cartItem->color_id;
            $cartItem->color_hex = $request->color_hex ?: $cartItem->color_hex;
            $cartItem->save();
        }

        // If Buy Now was clicked, go to cart; otherwise stay on the product page.
        if ($request->boolean('buy_now')) {
            return redirect()
                ->route('cart.index')
                ->with('success', 'Product added to cart.');
        }

        return back()->with('success', 'Product added to cart.');
    }

    /* =====================
       VIEW CART
    ====================== */
    public function viewCart()
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $cartItems = CartItem::with(['product.inventory', 'product.images'])
            ->where('customer_id', $user->id)
            ->get();

        // shipping type from session (pickup/delivery)
        $shippingType     = session('shipping.type', 'pickup');
        $shippingFeeCents = $this->calculateShippingFeeCents($user->city_id, $shippingType);

        return view('shop.cart.index', [
            'cartItems'        => $cartItems,
            'shippingType'     => $shippingType,
            'shippingFeeCents' => $shippingFeeCents,
        ]);
    }

    /* =====================
       UPDATE SHIPPING (AJAX)
    ====================== */
    public function updateShipping(Request $request)
    {
        if (! auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $data = $request->validate([
            'shipping_type' => 'required|in:pickup,delivery',
        ]);

        $shippingType = $data['shipping_type'];

        // save preference in session
        session(['shipping.type' => $shippingType]);

        $user = auth()->user();

        // recompute totals
        $cartItems = CartItem::with('product')
            ->where('customer_id', $user->id)
            ->get();

        $subtotalCents = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->product->price_cents ?? 0);
        });

        $shippingFeeCents = $this->calculateShippingFeeCents($user->city_id, $shippingType);
        $totalCents       = $subtotalCents + $shippingFeeCents;

        $subtotal    = $subtotalCents / 100;
        $shippingFee = $shippingFeeCents / 100;
        $total       = $totalCents / 100;

        $shippingText = $shippingType === 'pickup'
            ? 'Pickup (Free)'
            : 'Delivery: ₱' . number_format($shippingFee, 2);

        if ($request->expectsJson()) {
            return response()->json([
                'shipping_type'          => $shippingType,
                'shipping_fee_cents'     => $shippingFeeCents,
                'shipping_fee_formatted' => '₱' . number_format($shippingFee, 2),
                'shipping_text'          => $shippingText,
                'subtotal_cents'         => $subtotalCents,
                'subtotal_formatted'     => '₱' . number_format($subtotal, 2),
                'total_cents'            => $totalCents,
                'total_formatted'        => '₱' . number_format($total, 2),
            ]);
        }

        // fallback (non-JS)
        return redirect()->route('cart.index');
    }

    /* =====================
       REMOVE ITEM (by cart item ID)
    ====================== */
    public function removeFromCart($cartItemId)
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        CartItem::where('customer_id', $user->id)
            ->where('id', $cartItemId)
            ->delete();

        return redirect()->route('cart.index');
    }

    /* =====================
       UPDATE QUANTITY
       (RESTORED WORKING VERSION: BY PRODUCT + COLOR)
    ====================== */
    public function updateCartQuantity(Request $request, Product $product)
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
            'color'    => 'nullable|string|max:64',
        ]);

        $product->loadMissing('inventory');

        $stock = optional($product->inventory)->stock_level ?? 0;
        if ($stock <= 0) {
            return redirect()->route('cart.index')
                ->with('error', 'This product is out of stock.');
        }

        $requestedQty = (int) $request->quantity;
        $finalQty     = min($requestedQty, $stock);

        $query = CartItem::where('customer_id', $user->id)
            ->where('product_id', $product->id);

        if ($request->filled('color')) {
            $query->where('color', $request->input('color'));
        }

        $cartItem = $query->first();

        if ($cartItem) {
            $cartItem->quantity = $finalQty;
            $cartItem->save();
        }

        return redirect()->route('cart.index');
    }

    /* =====================
       CHECKOUT PAGE
    ====================== */
    public function checkoutPage()
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        /** @var \App\Models\Customer $customer */
        $customer = auth()->user(); // logged-in customer

        $cartItems = CartItem::with('product')
            ->where('customer_id', $customer->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        // Get names from IDs directly
        $provinceName = DB::table('provinces')->where('id', $customer->province_id)->value('name');
        $cityName     = DB::table('cities')->where('id', $customer->city_id)->value('name');
        $barangayName = DB::table('barangays')->where('id', $customer->barangay_id)->value('name');

        // shipping (same logic as cart)
        $shippingType     = session('shipping.type', 'pickup');
        $shippingFeeCents = $this->calculateShippingFeeCents($customer->city_id, $shippingType);

        return view('shop.cart.checkout', [
            'cartItems'        => $cartItems,
            'customer'         => $customer,
            'provinceName'     => $provinceName,
            'cityName'         => $cityName,
            'barangayName'     => $barangayName,
            'shippingType'     => $shippingType,
            'shippingFeeCents' => $shippingFeeCents,
        ]);
    }

    /* =====================
       FINAL CHECKOUT
    ====================== */
    public function checkout(Request $request)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        /** @var \App\Models\Customer $customer */
        $customer = auth()->user();

        $cartItems = CartItem::with('product')
            ->where('customer_id', $customer->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'phone'            => 'required|string|max:50',
            'house_number'     => 'required|string|max:100',
            'street'           => 'required|string|max:255',
            'postal_code'      => 'nullable|string|max:20',
            'payment_method'   => 'required|in:gcash,credit_card,paypal,cod',
            'gcash_reference'  => 'nullable|string|max:64',
            'gcash_proof'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Resolve names from IDs
        $provinceName = DB::table('provinces')->where('id', $customer->province_id)->value('name');
        $cityName     = DB::table('cities')->where('id', $customer->city_id)->value('name');
        $barangayName = DB::table('barangays')->where('id', $customer->barangay_id)->value('name');

        // totals
        $itemsTotalCents = (int) $cartItems->sum(function ($item) {
            return $item->quantity * ($item->product->price_cents ?? 0);
        });

        $shippingType     = session('shipping.type', 'pickup');
        $shippingFeeCents = $this->calculateShippingFeeCents($customer->city_id, $shippingType);

        $total_cents = $itemsTotalCents + $shippingFeeCents;

        $shipping_parts = array_filter([
            $data['house_number'] ?? null,
            $data['street'] ?? null,
            $barangayName ? 'Brgy. ' . $barangayName : null,
            $cityName ?: null,
            $provinceName ?: null,
            $data['postal_code'] ?? null,
        ]);

        $shipping_readable = implode(', ', $shipping_parts);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_id'      => $customer->id,
                'status'           => 'pending',
                'shipping_address' => $shipping_readable,
                'house_number'     => $data['house_number'],
                'street'           => $data['street'],
                'barangay'         => $barangayName,
                'city'             => $cityName,
                'province'         => $provinceName,
                'postal_code'      => $data['postal_code'] ?? null,
                'total_cents'      => $total_cents, // includes shipping now
            ]);

            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $cartItem->product_id,
                    'quantity'    => $cartItem->quantity,
                    'price_cents' => $cartItem->product->price_cents ?? 0,
                    'color'       => $cartItem->color ?? null,
                    'color_id'    => $cartItem->color_id ?? null,
                    'color_hex'   => $cartItem->color_hex ?? null,
                ]);

                $product = $cartItem->product;
                if ($product && isset($product->inventory)) {
                    $inventory = $product->inventory;
                    $inventory->stock_level = max(0, $inventory->stock_level - $cartItem->quantity);
                    $inventory->save();
                }
            }

            $paymentStatus = $data['payment_method'] === 'cod' ? 'pending' : 'paid';

            $payment = Payment::create([
                'order_id'         => $order->id,
                'payment_amount'   => $order->total_cents,
                'payment_method'   => $data['payment_method'],
                'reference_number' => 'REF-' . strtoupper(Str::random(10)),
                'payment_date'     => now(),
                'status'           => $paymentStatus,
            ]);

            // Handle optional GCash proof upload
            if ($data['payment_method'] === 'gcash') {
                $proofPath = null;

                if ($request->hasFile('gcash_proof') && $request->file('gcash_proof')->isValid()) {
                    // store in storage/app/public/payment_proofs/...
                    $proofPath = $request->file('gcash_proof')->store('payment_proofs', 'public');
                }

                if ($proofPath || !empty($data['gcash_reference'])) {
                    PaymentProof::create([
                        'payment_id' => $payment->id,
                        'file_path'  => $proofPath ?? '',
                        'reference'  => $data['gcash_reference'] ?? null,
                    ]);
                }
            }

            CartItem::where('customer_id', $customer->id)->delete();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Checkout failed: '.$e->getMessage());

            return back()->withErrors([
                'checkout' => 'Failed to place order. Please try again later.',
            ]);
        }

        return redirect()
            ->route('orders.completed')
            ->with('success', 'Order placed successfully.');
    }
}
