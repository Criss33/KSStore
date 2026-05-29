<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->with('category', 'primaryImage')
            ->where('is_active', true)
            ->when($request->search, fn ($query, $search) => $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('short_description', 'like', "%{$search}%")))
            ->when($request->category, fn ($query, $slug) => $query->whereHas('category', fn ($q) => $q->where('slug', $slug)))
            ->when($request->min_price, fn ($query, $price) => $query->where('price', '>=', $price))
            ->when($request->max_price, fn ($query, $price) => $query->where('price', '<=', $price));

        match ($request->sort) {
            'price' => $products->orderByRaw('COALESCE(discount_price, price) asc'),
            'popular' => $products->orderByDesc('reviews_count')->orderByDesc('rating'),
            'recent' => $products->latest(),
            default => $products->orderByDesc('is_featured')->latest(),
        };

        return view('shop.products', [
            'products' => $products->paginate(12)->withQueryString(),
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('shop.product-show', [
            'product' => $product->load('category', 'images', 'reviews.user'),
            'related' => Product::with('primaryImage', 'category')->where('category_id', $product->category_id)->whereKeyNot($product->id)->take(4)->get(),
        ]);
    }
}
