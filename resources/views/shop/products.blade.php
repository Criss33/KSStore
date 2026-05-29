<x-layouts.app title="Catalogo KStore">
    <section class="mx-auto max-w-7xl px-4 py-10 lg:px-8" x-data="{ loading:false }">
        <div class="mb-8 rounded-[32px] bg-ink p-8 text-white soft">
            <p class="font-black text-violet-200">Catalogo estilo premium</p>
            <h1 class="mt-2 text-4xl font-black">Encuentra tu proximo setup</h1>
        </div>
        <form class="mb-8 grid gap-3 rounded-[28px] bg-white p-4 soft dark:bg-white/5 md:grid-cols-[1fr_auto_auto_auto]" x-on:submit="loading=true">
            <input class="rounded-full border border-slate-200 px-5 py-3 outline-none focus:border-violetx dark:bg-transparent" name="search" value="{{ request('search') }}" placeholder="Buscar MacBook, iPhone, DJI...">
            <input class="rounded-full border border-slate-200 px-5 py-3 outline-none dark:bg-transparent" name="max_price" value="{{ request('max_price') }}" placeholder="Precio max">
            <select class="rounded-full border border-slate-200 px-5 py-3 outline-none dark:bg-transparent" name="sort">
                <option value="">Relevancia</option><option value="price" @selected(request('sort')==='price')>Precio</option><option value="popular" @selected(request('sort')==='popular')>Popularidad</option><option value="recent" @selected(request('sort')==='recent')>Recientes</option>
            </select>
            <button class="rounded-full bg-violetx px-7 py-3 font-black text-white">Filtrar</button>
        </form>
        <div class="mb-7 flex gap-3 overflow-x-auto pb-3">
            <a href="{{ route('products.index') }}" class="min-w-max rounded-full px-5 py-3 text-sm font-black {{ request('category') ? 'bg-white dark:bg-white/10' : 'bg-violetx text-white' }}">Todos</a>
            @foreach($categories as $category)<a class="min-w-max rounded-full px-5 py-3 text-sm font-black {{ request('category')===$category->slug ? 'bg-violetx text-white' : 'bg-white dark:bg-white/10' }}" href="{{ route('products.index', ['category'=>$category->slug]) }}">{{ $category->name }}</a>@endforeach
        </div>
        <div x-show="loading" class="mb-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@for($i=0;$i<4;$i++)<div class="h-80 rounded-[28px] skeleton"></div>@endfor</div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@forelse($products as $product)<x-product-card :product="$product" />@empty<div class="col-span-full rounded-[28px] bg-white p-12 text-center soft"><h2 class="text-2xl font-black">Sin resultados</h2><p class="mt-2 text-slate-500">Prueba otra busqueda o categoria.</p></div>@endforelse</div>
        <div class="mt-8">{{ $products->links() }}</div>
    </section>
</x-layouts.app>
