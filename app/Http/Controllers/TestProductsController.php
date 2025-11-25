<?php

// app/Http/Controllers/TestProductsController.php
namespace App\Http\Controllers;

use App\Models\Product;

class TestProductsController extends Controller
{
    public function index()
    {
        $products = Product::with('inventory')
            ->latest()
            ->paginate(12); // adjust page size

        return view('test-products', compact('products'));
    }
}
