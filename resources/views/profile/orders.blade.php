<x-layouts.app title="Mis pedidos | KStore">
    <section class="mx-auto max-w-5xl px-4 py-10">
        <h1 class="mb-6 text-4xl font-black">Mis pedidos</h1>
        <div class="space-y-4">@forelse($orders as $order)<div class="rounded-[26px] bg-white p-5 soft dark:bg-white/5"><div class="flex flex-wrap justify-between gap-3"><p class="font-black">{{ $order->order_number }}</p><p class="font-black text-violetx">{{ \App\Support\Currency::cop($order->total) }}</p></div><p class="mt-2 text-sm text-slate-500">{{ $order->status }} · {{ $order->items->count() }} productos · {{ $order->created_at->format('d/m/Y') }}</p></div>@empty<div class="rounded-[26px] bg-white p-10 text-center soft dark:bg-white/5">Aun no tienes pedidos.</div>@endforelse</div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </section>
</x-layouts.app>
