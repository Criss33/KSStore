<x-layouts.app title="Checkout | KStore">
    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-[1fr_380px] lg:px-8">
        <form method="POST" action="{{ route('checkout.store') }}" class="rounded-[30px] bg-white p-6 soft dark:bg-white/5">@csrf
            <h1 class="mb-6 text-4xl font-black">Checkout</h1>
            @if($errors->any())
                <div class="mb-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">{{ $errors->first() }}</div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                @foreach(['name'=>'Nombre completo','email'=>'Email','phone'=>'Telefono','city'=>'Ciudad','state'=>'Departamento','line_one'=>'Direccion'] as $name=>$label)
                    <label class="space-y-2"><span class="text-sm font-bold">{{ $label }}</span><input name="{{ $name }}" value="{{ old($name, auth()->user()->$name ?? '') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 dark:bg-transparent" required></label>
                @endforeach
                <label class="space-y-2"><span class="text-sm font-bold">Metodo pago</span><select name="payment_method" class="w-full rounded-2xl border border-slate-200 px-4 py-3 dark:bg-transparent"><option value="card">Tarjeta</option><option value="transfer">Transferencia</option><option value="cash">Contra entrega</option></select></label>
            </div>
            <div class="mt-6 rounded-2xl bg-cloud p-4 text-sm text-slate-600 dark:bg-white/10 dark:text-slate-300">Al confirmar, KStore registra el pago en modo demo, descuenta inventario y genera tu factura digital automaticamente.</div>
            <button class="mt-6 rounded-full bg-violetx px-8 py-4 font-black text-white">Confirmar pedido y generar factura</button>
        </form>
        <aside class="h-max rounded-[30px] bg-ink p-6 text-white soft"><h2 class="text-2xl font-black">Tu compra</h2>@foreach($cart->items as $item)<p class="mt-4 flex justify-between text-sm"><span>{{ $item->quantity }}x {{ $item->product->name }}</span><span>{{ \App\Support\Currency::cop($item->total) }}</span></p>@endforeach<p class="mt-6 flex justify-between border-t border-white/20 pt-5 text-xl font-black"><span>Total</span><span>{{ \App\Support\Currency::cop($totals['total']) }}</span></p></aside>
    </section>
</x-layouts.app>
