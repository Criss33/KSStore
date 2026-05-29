<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function current(): Cart
    {
        return Cart::firstOrCreate(
            Auth::check() ? ['user_id' => Auth::id()] : ['session_id' => session()->getId()],
            Auth::check() ? ['session_id' => session()->getId()] : []
        )->load('items.product.primaryImage');
    }

    public function add(Product $product, int $quantity = 1): Cart
    {
        $cart = $this->current();
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $item->quantity = min($product->stock, ($item->exists ? $item->quantity : 0) + max(1, $quantity));
        $item->unit_price = $product->current_price;
        $item->save();

        return $this->recalculate($cart);
    }

    public function update(int $itemId, int $quantity): Cart
    {
        $cart = $this->current();
        $item = $cart->items()->whereKey($itemId)->firstOrFail();
        $quantity <= 0 ? $item->delete() : $item->update(['quantity' => min($item->product->stock, $quantity)]);

        return $this->recalculate($cart);
    }

    public function applyCoupon(?string $code): Cart
    {
        $cart = $this->current();
        $cart->coupon_code = $code ? strtoupper($code) : null;

        return $this->recalculate($cart);
    }

    public function totals(?Cart $cart = null): array
    {
        $cart ??= $this->current();
        $subtotal = $cart->items->sum(fn ($item) => $item->total);
        $shipping = $subtotal >= 300000 ? 0 : 18000;
        $discount = (float) $cart->discount_total;
        $tax = round(max(0, $subtotal - $discount) * 0.08, 2);

        return compact('subtotal', 'shipping', 'discount', 'tax') + ['total' => max(0, $subtotal - $discount + $shipping + $tax)];
    }

    public function recalculate(Cart $cart): Cart
    {
        $cart->load('items.product');
        $subtotal = $cart->items->sum(fn ($item) => $item->total);
        $coupon = $cart->coupon_code ? Coupon::where('code', $cart->coupon_code)->first() : null;
        $cart->discount_total = $coupon ? $coupon->discountFor($subtotal) : 0;
        $cart->save();

        return $cart->fresh('items.product.primaryImage');
    }
}
