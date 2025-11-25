<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingsController extends Controller
{
    public function index(Request $r)
    {
        $stars = (int) $r->get('stars', 0);      // 0 = all, 1..5 filter
        $query = Review::query()->with([
            'customer:id,name',
            'product:id,name',
            'photos',
        ]);

        if ($stars >= 1 && $stars <= 5) {
            $query->where('rating', $stars);
        }

        // summary
        $totals = Review::selectRaw('rating, COUNT(*) as c')
            ->groupBy('rating')->pluck('c', 'rating');   // [5=>10,4=>7,...]
        $totalReviews = (int) $totals->sum();
        $avg = (float) Review::avg('rating');

        // normalize distribution 5..1
        $dist = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = (int) ($totals[$i] ?? 0);
            $percent = $totalReviews ? round($count * 100 / $totalReviews) : 0;
            $dist[] = ['stars'=>$i, 'count'=>$count, 'percent'=>$percent];
        }

        $reviews = $query->latest()->paginate(10)->withQueryString();

        return view('admin.ratings.index', compact('reviews','avg','totalReviews','dist','stars'));
    }
}
