<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use App\Models\RatingPhoto;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    /**
     * Store a new review for a product.
     */
    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        $data = $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
            'order_id'   => 'nullable|integer',
            'photos.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        // Create review first
        $review = Review::create([
            'product_id'  => $product->id,
            'customer_id' => $user ? $user->id : null,
            'order_id'    => $data['order_id'] ?? null,
            'rating'      => (int) $data['rating'],
            'comment'     => $data['comment'] ?? null,
        ]);

        /* ✅ HANDLE IMAGE UPLOADS */
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {

                $path = $photo->store('reviews', 'public');

                RatingPhoto::create([
                    'review_id' => $review->id,
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Thank you! Your review has been posted.');
    }
}
