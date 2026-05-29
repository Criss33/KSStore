<x-layouts.app title="KStore | Tecnologia de Ultima Generacion">
    <section class="bg-gradient-to-b from-white to-cloud dark:from-[#090D1E] dark:to-[#070A16]">
        <div class="mx-auto grid min-h-[78vh] max-w-7xl items-center gap-10 px-4 py-12 lg:grid-cols-[1fr_.9fr] lg:px-8">
            <div class="space-y-8">
                <div class="inline-flex rounded-full bg-violetx/10 px-4 py-2 text-sm font-black text-violetx">Ofertas premium hasta 15% OFF</div>
                <h1 class="max-w-4xl text-5xl font-black leading-[1.02] tracking-tight md:text-7xl">Tecnologia de Ultima Generacion</h1>
                <p class="max-w-2xl text-lg leading-8 text-slate-600 dark:text-slate-300">Computadores, celulares, consolas, audio y accesorios seleccionados con experiencia de compra rapida, elegante y segura.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="rounded-full bg-violetx px-7 py-4 font-black text-white shadow-xl shadow-violetx/25 transition hover:-translate-y-0.5">Explorar productos</a>
                    <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="rounded-full bg-ink px-7 py-4 font-black text-white transition hover:-translate-y-0.5">Ver ofertas</a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-8 rounded-full bg-violetx/20 blur-3xl"></div>
                <img class="relative w-full rounded-[36px] object-cover soft" src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=1400&q=90" alt="Laptop premium KStore">
            </div>
        </div>
    </section>

    <section class="mx-auto -mt-8 grid max-w-7xl gap-4 px-4 md:grid-cols-3 lg:px-8">
        @foreach(['Envio Gratis'=>'En compras superiores a COP $300.000','Compra Segura'=>'Pagos protegidos y datos cifrados','Garantia Oficial'=>'Soporte directo y cambios faciles'] as $title => $text)
            <div class="rounded-[26px] bg-white p-6 soft dark:bg-white/5"><p class="text-lg font-black">{{ $title }}</p><p class="mt-1 text-sm text-slate-500">{{ $text }}</p></div>
        @endforeach
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 lg:px-8">
        <div class="mb-7 flex items-end justify-between"><div><p class="font-black text-violetx">Categorias</p><h2 class="text-3xl font-black">Compra por universo</h2></div><a class="font-bold text-violetx" href="{{ route('products.index') }}">Ver todo</a></div>
        <div class="flex gap-3 overflow-x-auto pb-3">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="min-w-max rounded-full bg-white px-5 py-3 text-sm font-black shadow-sm transition hover:bg-violetx hover:text-white dark:bg-white/10">{{ $category->name }}</a>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 lg:px-8">
        <div class="mb-7"><p class="font-black text-violetx">Destacados</p><h2 class="text-3xl font-black">Tecnologia premium lista para enviar</h2></div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach($featured as $product)<x-product-card :product="$product" />@endforeach</div>
    </section>
</x-layouts.app>
