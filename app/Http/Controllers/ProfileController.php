<?php

namespace App\Http\Controllers;

class ProfileController extends Controller
{
    public function orders()
    {
        return view('profile.orders', ['orders' => auth()->user()->orders()->with('items')->latest()->paginate(10)]);
    }

    public function wishlist()
    {
        return view('profile.wishlist', ['items' => auth()->user()->wishlists()->with('product.primaryImage', 'product.category')->latest()->get()]);
    }
}
