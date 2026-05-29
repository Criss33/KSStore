<x-layouts.app title="Carrito | KStore">
    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-[1fr_380px] lg:px-8">
        <div class="space-y-4"><h1 class="text-4xl font-black">Carrito</h1>
            @forelse($cart->items as $item)
                <div class="grid gap-4 rounded-[28px] bg-white p-4 soft dark:bg-white/5 sm:grid-cols-[130px_1fr_auto]">
                    <img class="h-32 w-full rounded-2xl object-cover" src="{{ $item->product->primaryImage?->url }}" alt="{{ $item->product->name }}">
                    <div><h2 class="text-xl font-black">{{ $item->product->name }}</h2><p class="text-sm text-slate-500">{{ $item->product->short_description }}</p><p class="mt-2 font-black text-violetx">{{ \App\Support\Currency::cop($item->unit_price) }}</p></div>
                    <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">@csrf @method('PATCH')<input name="quantity" type="number" min="0" value="{{ $item->quantity }}" class="w-20 rounded-full border px-4 py-2 dark:bg-transparent"><button class="rounded-full bg-ink px-4 py-2 text-sm font-bold text-white">OK</button></form>
                </div>
            @empty
                <div class="rounded-[30px] bg-white p-14 text-center soft dark:bg-white/5"><h2 class="text-2xl font-black">Tu carrito esta vacio</h2><a class="mt-5 inline-flex rounded-full bg-violetx px-6 py-3 font-black text-white" href="{{ route('products.index') }}">Explorar productos</a></div>
            @endforelse
        </div>
        <aside class="h-max rounded-[30px] bg-white p-6 soft dark:bg-white/5"><h2 class="text-2xl font-black">Resumen</h2>
            <form method="POST" action="{{ route('cart.coupon') }}" class="mt-5 flex gap-2">@csrf<input name="code" value="{{ $cart->coupon_code }}" placeholder="Cupon" class="min-w-0 flex-1 rounded-full border px-4 py-3 dark:bg-transparent"><button class="rounded-full bg-violetx px-5 font-black text-white">Aplicar</button></form>
            <div class="mt-6 space-y-3 text-sm font-bold"><p class="flex justify-between"><span>Subtotal</span><span>{{ \App\Support\Currency::cop($totals['subtotal']) }}</span></p><p class="flex justify-between"><span>Descuento</span><span>-{{ \App\Support\Currency::cop($totals['discount']) }}</span></p><p class="flex justify-between"><span>Envio</span><span>{{ \App\Support\Currency::cop($totals['shipping']) }}</span></p><p class="flex justify-between"><span>Impuestos</span><span>{{ \App\Support\Currency::cop($totals['tax']) }}</span></p><p class="flex justify-between border-t pt-4 text-xl"><span>Total</span><span>{{ \App\Support\Currency::cop($totals['total']) }}</span></p></div>
            <a href="{{ route('checkout.index') }}" class="mt-6 block rounded-full bg-ink px-6 py-4 text-center font-black text-white hover:bg-violetx">Checkout</a>
        </aside>
    </section>
</x-layouts.app>
