<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ShopController extends Controller
{
    /**
     * Display a listing of products.
     * Includes out-of-stock products (they will appear with stock_level = 0).
     */
    public function index(Request $request)
    {
        // read filters from the query string
        $category = $request->string('category')->toString();
        $q        = $request->string('q')->toString();
        $sort     = $request->string('sort', 'new')->toString(); // new|price_asc|price_desc

        // NOTE: we intentionally do NOT filter products by inventory > 0 here.
        // We eager-load 'inventory' so the Blade can read stock_level and render "Out of Stock".
        $products = Product::with('inventory')
            ->when($category, fn($qr) => $qr->where('category', $category))
            ->when($q, fn($qr) => $qr->where(function($sub) use ($q) {
                $sub->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('description', 'LIKE', "%{$q}%");
            }))
            ->when($sort === 'price_asc',  fn($qr) => $qr->orderBy('price_cents', 'asc'))
            ->when($sort === 'price_desc', fn($qr) => $qr->orderBy('price_cents', 'desc'))
            ->when($sort === 'new',        fn($qr) => $qr->orderBy('created_at', 'desc'))
            ->paginate(12)
            ->withQueryString();

        // categories list for sidebar / filter
        $categories = Product::query()
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        //
        // Reviews: fetch a small recent sample and compute average & total.
        // If you added a 'valid' boolean to reviews, only include valid ones.
        //
        $reviewsQuery = Review::with(['customer:id,name', 'product:id,name'])
            ->latest();

        if (Schema::hasColumn('reviews', 'valid')) {
            $reviewsQuery->where('valid', true);
        }

        $reviews = $reviewsQuery->take(5)->get();

        $avgQuery   = Review::query();
        $countQuery = Review::query();

        if (Schema::hasColumn('reviews', 'valid')) {
            $avgQuery->where('valid', true);
            $countQuery->where('valid', true);
        }

        $average      = $avgQuery->avg('rating') ?: 0;
        $totalReviews = $countQuery->count();

        return view('shop.index', compact(
            'products',
            'categories',
            'category',
            'q',
            'sort',
            'reviews',
            'average',
            'totalReviews'
        ));
    }

    /**
     * Show a single product.
     * Allows viewing even when out of stock (blade can disable "Add to cart" or show "Out of Stock").
     */
    public function show(Product $product)
    {
        //
        // Eager-load relations used by the show view.
        // IMPORTANT: load images.color so each ProductImage has its Color model.
        //
        $product->load([
            'images.color',          // <- color-specific images
            'colors',                // available colors (pivot)
            'inventory',
            'reviews' => function ($q) {
                // order newest first
                $q->latest();
            },
            'reviews.customer:id,name',
        ]);

        // If you have a 'valid' boolean in reviews and want to show only valid ones:
        if (Schema::hasColumn('reviews', 'valid')) {
            $filteredReviews = $product->reviews->where('valid', true)->values();
        } else {
            $filteredReviews = $product->reviews;
        }

        // Aggregates for display on the product page:
        $productReviewsCount = $filteredReviews->count();
        $productAvg          = $productReviewsCount
            ? round($filteredReviews->avg('rating'), 2)
            : null;

        return view('shop.show', [
            'product'               => $product,
            'filteredReviews'       => $filteredReviews,
            'productAvg'            => $productAvg,
            'productReviewsCount'   => $productReviewsCount,
        ]);
    }
}
