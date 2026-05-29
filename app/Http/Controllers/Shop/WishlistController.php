<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;

class WishlistController extends Controller
{
    public function toggle(Product $product)
    {
        $wishlist = auth()->user()->wishlists()->where('product_id', $product->id)->first();
        $wishlist ? $wishlist->delete() : auth()->user()->wishlists()->create(['product_id' => $product->id]);

        return back()->with('toast', 'Wishlist actualizada.');
    }
}
