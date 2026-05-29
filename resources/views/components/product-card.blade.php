@props(['product'])
<article class="group overflow-hidden rounded-[28px] border border-white bg-white p-3 soft transition duration-300 hover:-translate-y-1 hover:shadow-2xl dark:border-white/10 dark:bg-white/5">
    <a href="{{ route('products.show', $product) }}" class="block overflow-hidden rounded-[22px] bg-cloud">
        <img loading="lazy" class="h-56 w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $product->primaryImage?->url ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $product->name }}">
    </a>
    <div class="space-y-3 p-3">
        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-violetx/10 px-3 py-1 text-xs font-bold text-violetx">{{ $product->category->name }}</span>
            <span class="text-xs font-bold text-amber-500">★ {{ number_format($product->rating, 1) }}</span>
        </div>
        <a href="{{ route('products.show', $product) }}" class="line-clamp-2 min-h-14 text-lg font-black tracking-tight hover:text-violetx">{{ $product->name }}</a>
        <p class="line-clamp-2 min-h-10 text-sm text-slate-500 dark:text-slate-300">{{ $product->short_description }}</p>
        <div class="flex items-end justify-between gap-3">
            <div>
                <p class="text-2xl font-black text-violetx">{{ \App\Support\Currency::cop($product->current_price) }}</p>
                @if($product->discount_price)<p class="text-xs font-semibold text-slate-400 line-through">{{ \App\Support\Currency::cop($product->price) }}</p>@endif
            </div>
            <form method="POST" action="{{ route('cart.add', $product) }}">@csrf<button class="rounded-full bg-ink px-4 py-3 text-sm font-bold text-white transition hover:bg-violetx">Agregar</button></form>
        </div>
    </div>
</article>
