<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(CartService $cartService)
    {
        $cart = $cartService->current();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('toast', 'Agrega productos antes de finalizar la compra.');
        }

        return view('shop.checkout', ['cart' => $cart, 'totals' => $cartService->totals($cart)]);
    }

    public function store(Request $request, CartService $cartService)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:40'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'max:80'],
            'line_one' => ['required', 'string', 'max:180'],
            'payment_method' => ['required', 'string'],
        ]);

        $cart = $cartService->current();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('toast', 'Tu carrito esta vacio.');
        }

        $cart->load('items.product');
        foreach ($cart->items as $item) {
            if ($item->quantity > $item->product->stock) {
                return back()->withErrors(['stock' => "Stock insuficiente para {$item->product->name}."])->withInput();
            }
        }

        $totals = $cartService->totals($cart);

        $order = DB::transaction(function () use ($cart, $totals, $data) {
            $orderNumber = 'KS-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => $orderNumber,
                'invoice_number' => 'FAC-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5)),
                'invoiced_at' => now(),
                'status' => 'processing',
                'payment_status' => 'paid',
                'payment_method' => $data['payment_method'],
                'coupon_code' => $cart->coupon_code,
                'subtotal' => $totals['subtotal'],
                'discount_total' => $totals['discount'],
                'shipping_total' => $totals['shipping'],
                'tax_total' => $totals['tax'],
                'total' => $totals['total'],
                'shipping_address' => $data,
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                ]);
                $item->product->decrement('stock', $item->quantity);
            }

            $order->payments()->create([
                'provider' => $data['payment_method'],
                'transaction_id' => 'PAY-' . Str::upper(Str::random(10)),
                'status' => 'paid',
                'amount' => $order->total,
                'payload' => ['message' => 'Pago registrado en modo demo KStore'],
            ]);
            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('checkout.success', ['order' => $order->order_number])->with('toast', "Pedido {$order->order_number} creado.");
    }

    public function success(Order $order)
    {
        return view('shop.order-success', ['order' => $order->load('items', 'payments')]);
    }

    public function invoice(Order $order)
    {
        return view('shop.invoice', ['order' => $order->load('items', 'payments')]);
    }
}
