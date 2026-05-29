<x-layouts.app title="Pedido confirmado | KStore">
    <section class="mx-auto max-w-5xl px-4 py-12 lg:px-8">
        <div class="rounded-[34px] bg-white p-8 text-center soft dark:bg-white/5">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-100 text-3xl font-black text-emerald-600">OK</div>
            <h1 class="mt-5 text-4xl font-black">Compra confirmada</h1>
            <p class="mt-3 text-slate-500 dark:text-slate-300">Tu pedido {{ $order->order_number }} fue procesado correctamente y la factura {{ $order->invoice_number }} ya esta disponible.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('checkout.invoice', ['order' => $order->order_number]) }}" class="rounded-full bg-violetx px-6 py-3 font-black text-white">Ver factura</a>
                <a href="{{ route('products.index') }}" class="rounded-full bg-ink px-6 py-3 font-black text-white">Seguir comprando</a>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
            <div class="rounded-[30px] bg-white p-6 soft dark:bg-white/5">
                <h2 class="text-2xl font-black">Productos comprados</h2>
                <div class="mt-5 space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-4 text-sm dark:border-white/10">
                            <div><p class="font-black">{{ $item->product_name }}</p><p class="text-slate-500">{{ $item->quantity }} x {{ \App\Support\Currency::cop($item->unit_price) }}</p></div>
                            <p class="font-black">{{ \App\Support\Currency::cop($item->total) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <aside class="h-max rounded-[30px] bg-ink p-6 text-white soft">
                <h2 class="text-2xl font-black">Resumen</h2>
                <p class="mt-4 flex justify-between text-sm"><span>Subtotal</span><span>{{ \App\Support\Currency::cop($order->subtotal) }}</span></p>
                <p class="mt-3 flex justify-between text-sm"><span>Descuento</span><span>-{{ \App\Support\Currency::cop($order->discount_total) }}</span></p>
                <p class="mt-3 flex justify-between text-sm"><span>Envio</span><span>{{ \App\Support\Currency::cop($order->shipping_total) }}</span></p>
                <p class="mt-3 flex justify-between text-sm"><span>Impuestos</span><span>{{ \App\Support\Currency::cop($order->tax_total) }}</span></p>
                <p class="mt-5 flex justify-between border-t border-white/20 pt-5 text-xl font-black"><span>Total</span><span>{{ \App\Support\Currency::cop($order->total) }}</span></p>
            </aside>
        </div>
    </section>
</x-layouts.app>
