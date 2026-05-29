<x-layouts.app title="{{ $product->name }} | KStore" description="{{ $product->short_description }}">
    <section class="mx-auto grid max-w-7xl gap-10 px-4 py-10 lg:grid-cols-2 lg:px-8" x-data="{ image: '{{ $product->images->first()?->url }}', qty: 1 }">
        <div>
            <img class="h-[520px] w-full rounded-[34px] object-cover soft" x-bind:src="image" alt="{{ $product->name }}">
            <div class="mt-4 grid grid-cols-4 gap-3">@foreach($product->images as $img)<button x-on:click="image='{{ $img->url }}'"><img class="h-24 w-full rounded-2xl object-cover" src="{{ $img->url }}" alt="{{ $img->alt }}"></button>@endforeach</div>
        </div>
        <div class="space-y-6">
            <a class="font-black text-violetx" href="{{ route('products.index', ['category'=>$product->category->slug]) }}">{{ $product->category->name }}</a>
            <h1 class="text-5xl font-black tracking-tight">{{ $product->name }}</h1>
            <p class="text-lg leading-8 text-slate-600 dark:text-slate-300">{{ $product->description }}</p>
            <div class="flex items-end gap-4"><p class="text-4xl font-black text-violetx">{{ \App\Support\Currency::cop($product->current_price) }}</p>@if($product->discount_price)<p class="text-lg font-bold text-slate-400 line-through">{{ \App\Support\Currency::cop($product->price) }}</p>@endif</div>
            <p class="font-bold text-amber-500">★ {{ number_format($product->rating, 1) }} · {{ $product->reviews_count }} reviews · Stock {{ $product->stock }}</p>
            <form method="POST" action="{{ route('cart.add', $product) }}" class="flex gap-3">@csrf
                <input type="number" min="1" max="{{ $product->stock }}" name="quantity" x-model="qty" class="w-24 rounded-full border border-slate-200 px-5 py-4 font-bold dark:bg-transparent">
                <button class="rounded-full bg-violetx px-8 py-4 font-black text-white shadow-xl shadow-violetx/25">Agregar al carrito</button>
            </form>
            @auth <form method="POST" action="{{ route('wishlist.toggle', $product) }}">@csrf<button class="rounded-full bg-white px-6 py-3 font-black soft dark:bg-white/10">Guardar en wishlist</button></form>@endauth
            <div class="grid gap-3 sm:grid-cols-2">@foreach($product->specifications ?? [] as $key => $value)<div class="rounded-2xl bg-white p-4 dark:bg-white/5"><p class="text-xs font-bold text-slate-400">{{ $key }}</p><p class="font-black">{{ $value }}</p></div>@endforeach</div>
        </div>
    </section>
    <section class="mx-auto max-w-7xl px-4 py-8 lg:px-8"><h2 class="mb-5 text-3xl font-black">Relacionados</h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach($related as $product)<x-product-card :product="$product" />@endforeach</div></section>
</x-layouts.app>
