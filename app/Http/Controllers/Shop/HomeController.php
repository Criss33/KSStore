<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('shop.home', [
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'featured' => Product::with('category', 'primaryImage')->where('is_featured', true)->latest()->take(12)->get(),
            'latest' => Product::with('category', 'primaryImage')->where('is_active', true)->latest()->take(8)->get(),
        ]);
    }
}
