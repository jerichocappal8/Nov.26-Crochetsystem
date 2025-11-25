<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\RatingPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CustomerRatingsController extends Controller
{
    public function index()
    {
        $customer = Auth::user();
        $hasOrderId = Schema::hasColumn('reviews', 'order_id');

        $query = Order::with('items')
            ->where('customer_id', $customer->id)
            ->where('status', Order::COMPLETED);

        if ($hasOrderId) {
            $query->whereDoesntHave('review');
        }

        $orders = $query->latest()->get();

        return view('customer.ratings.index', compact('orders', 'hasOrderId'));
    }

    public function create(Order $order)
    {
        $customer = Auth::user();
        if ($order->customer_id !== $customer->id) {
            abort(403);
        }
        if ($order->status !== Order::COMPLETED) {
            return redirect()->route('orders.index')->with('error', 'Order must be completed to rate.');
        }

        $hasOrderId = Schema::hasColumn('reviews', 'order_id');
        if ($hasOrderId && $order->review) {
            return redirect()->route('orders.index')->with('success', 'You have already rated this order.');
        }

        return view('customer.ratings.create', compact('order', 'hasOrderId'));
    }

    public function store(Request $request, Order $order)
    {
        $customer = Auth::user();

        // basic guards
        if ($order->customer_id !== $customer->id) {
            abort(403);
        }
        if ($order->status !== Order::COMPLETED) {
            return back()->with('error', 'Order not eligible for rating.');
        }

        $hasOrderId = Schema::hasColumn('reviews', 'order_id');
        if ($hasOrderId && $order->review) {
            return redirect()->route('orders.index')->with('success', 'This order has already been reviewed.');
        }

        // validate including photos
        $data = $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:2000',
            'photos.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB each
        ]);

        $order->load('items.product');

        $firstItem = $order->items->first();
        if (! $firstItem) {
            return back()->withErrors(['order' => 'This order has no product to attach the review to.']);
        }

        $productId = $firstItem->product_id ?? ($firstItem->product->id ?? null);

        DB::beginTransaction();

        try {
            // --- create review ---
            $review = new Review();
            $review->rating  = $data['rating'];
            $review->comment = $data['comment'] ?? null;

            if (Schema::hasColumn('reviews', 'customer_id')) {
                $review->customer_id = $customer->id;
            }

            if (Schema::hasColumn('reviews', 'order_id')) {
                $review->order_id = $order->id;
            }

            if (Schema::hasColumn('reviews', 'product_id') && $productId) {
                $review->product_id = $productId;
            }

            $review->save();

            // --- save uploaded photos (if any) ---
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    if (! $photo || ! $photo->isValid()) {
                        continue;
                    }

                    // store under storage/app/public/rating_photos
                    $path = $photo->store('rating_photos', 'public');

                    RatingPhoto::create([
                        'review_id' => $review->id,
                        'file_path' => $path,
                    ]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()
                ->withErrors(['rating' => 'Failed to save rating. Please try again.'])
                ->withInput();
        }

        return redirect()
            ->route('orders.index')
            ->with('success', 'Thank you for rating your order!');
    }
}
