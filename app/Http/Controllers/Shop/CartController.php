<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show(CartService $cartService)
    {
        $cart = $cartService->current();

        return view('shop.cart', ['cart' => $cart, 'totals' => $cartService->totals($cart)]);
    }

    public function add(Request $request, Product $product, CartService $cartService)
    {
        $cartService->add($product, (int) $request->integer('quantity', 1));

        return back()->with('toast', "{$product->name} agregado al carrito.");
    }

    public function update(Request $request, int $item, CartService $cartService)
    {
        $cartService->update($item, (int) $request->integer('quantity'));

        return back()->with('toast', 'Carrito actualizado.');
    }

    public function coupon(Request $request, CartService $cartService)
    {
        $cartService->applyCoupon($request->string('code')->toString());

        return back()->with('toast', 'Cupon aplicado.');
    }
}
