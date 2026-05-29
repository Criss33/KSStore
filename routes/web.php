<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/carrito', [CartController::class, 'show'])->name('cart.show');
Route::post('/carrito/{product:slug}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrito/items/{item}', [CartController::class, 'update'])->name('cart.update');
Route::post('/carrito/cupon', [CartController::class, 'coupon'])->name('cart.coupon');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/pedido/{order:order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/pedido/{order:order_number}/factura', [CheckoutController::class, 'invoice'])->name('checkout.invoice');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.store');
Route::get('/registro', [AuthController::class, 'register'])->name('register');
Route::post('/registro', [AuthController::class, 'store'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/wishlist/{product:slug}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/mi-cuenta/pedidos', [ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/mi-cuenta/wishlist', [ProfileController::class, 'wishlist'])->name('profile.wishlist');
});

Route::view('/password/recuperar', 'auth.forgot-password')->name('password.request');
Route::view('/sitemap.xml', 'seo.sitemap')->name('sitemap');
