<!doctype html>
<html lang="es" x-data="{ dark: localStorage.theme === 'dark', mobile: false }" x-bind:class="dark ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'KStore | Tecnologia premium' }}</title>
    <meta name="description" content="{{ $description ?? 'Compra computadores, celulares, audio, consolas, drones y accesorios gaming premium en KStore.' }}">
    <meta property="og:title" content="{{ $title ?? 'KStore' }}">
    <meta property="og:description" content="{{ $description ?? 'Ecommerce tecnologico moderno con ofertas premium.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] }, colors: { ink: '#0B1023', violetx: '#6C4CF1', cloud: '#F5F7FB' } } } }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important}.glass{backdrop-filter:blur(18px)}.soft{box-shadow:0 18px 60px rgba(11,16,35,.10)}.skeleton{background:linear-gradient(90deg,#f2f4f8,#fff,#f2f4f8);background-size:200% 100%;animation:shimmer 1.5s infinite}@keyframes shimmer{to{background-position:-200% 0}}</style>
</head>
<body class="bg-cloud text-ink antialiased dark:bg-[#070A16] dark:text-white">
    @php
        $cartCount = app(\App\Services\CartService::class)->current()->items->sum('quantity');
    @endphp
    <header class="sticky top-0 z-50 border-b border-white/70 bg-white/82 glass dark:border-white/10 dark:bg-[#090D1E]/84">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 lg:px-8">
            <a href="{{ route('home') }}" class="text-2xl font-black tracking-tight">K<span class="text-violetx">Store</span></a>
            <div class="hidden items-center gap-8 text-sm font-semibold text-slate-600 dark:text-slate-200 md:flex">
                <a class="hover:text-violetx" href="{{ route('products.index') }}">Catalogo</a>
                <a class="hover:text-violetx" href="{{ route('products.index', ['sort' => 'popular']) }}">Populares</a>
                <a class="hover:text-violetx" href="{{ route('products.index', ['sort' => 'recent']) }}">Novedades</a>
                @auth <a class="hover:text-violetx" href="{{ route('profile.wishlist') }}">Wishlist</a> @endauth
            </div>
            <div class="flex items-center gap-2">
                <button class="rounded-full p-2 hover:bg-slate-100 dark:hover:bg-white/10" x-on:click="dark=!dark;localStorage.theme=dark?'dark':'light'" aria-label="Modo oscuro">DM</button>
                <a href="{{ route('cart.show') }}" class="relative inline-flex items-center gap-2 rounded-full bg-ink px-4 py-2 text-sm font-bold text-white shadow-lg shadow-slate-900/15 transition hover:bg-violetx" aria-label="Carrito con {{ $cartCount }} productos">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M7 8h14l-1.6 7.2a2 2 0 0 1-2 1.6H9.2a2 2 0 0 1-2-1.6L5.4 4.8H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 21h.01M18 21h.01" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                    <span>Carrito</span>
                    <span class="grid h-6 min-w-6 place-items-center rounded-full bg-violetx px-2 text-xs text-white">{{ $cartCount }}</span>
                </a>
                @guest
                    <a href="{{ route('login') }}" class="hidden rounded-full px-4 py-2 text-sm font-bold hover:bg-white md:block">Entrar</a>
                @else
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="hidden rounded-full px-4 py-2 text-sm font-bold hover:bg-white dark:hover:bg-white/10 md:block">Salir</button></form>
                @endguest
                <button class="rounded-full p-2 md:hidden" x-on:click="mobile=!mobile">Menu</button>
            </div>
        </nav>
        <div class="border-t border-slate-200 px-4 py-3 dark:border-white/10 md:hidden" x-show="mobile" x-cloak>
            <a class="block py-2" href="{{ route('products.index') }}">Catalogo</a>
            <a class="block py-2" href="{{ route('cart.show') }}">Carrito ({{ $cartCount }})</a>
            @guest <a class="block py-2" href="{{ route('login') }}">Entrar</a> @endguest
        </div>
    </header>

    @if (session('toast'))
        <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,3200)" class="fixed right-4 top-20 z-50 rounded-2xl bg-ink px-5 py-3 text-sm font-semibold text-white soft">{{ session('toast') }}</div>
    @endif

    <main>{{ $slot }}</main>

    <footer class="mt-24 bg-ink text-white">
        <div class="mx-auto max-w-7xl px-4 pt-14 lg:px-8">
            <div class="grid gap-5 rounded-[34px] border border-white/10 bg-white/[.06] p-6 shadow-2xl shadow-violetx/10 lg:grid-cols-[1fr_auto] lg:items-center lg:p-8">
                <div>
                    <p class="text-sm font-black uppercase tracking-[.22em] text-violet-200">KStore Colombia</p>
                    <h2 class="mt-3 max-w-3xl text-3xl font-black leading-tight md:text-5xl">Tecnologia premium, precios en pesos colombianos y factura digital al instante.</h2>
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex h-12 items-center justify-center rounded-full bg-white px-6 text-sm font-black text-ink transition hover:bg-violetx hover:text-white">Explorar catalogo</a>
            </div>

            <div class="grid gap-10 py-12 lg:grid-cols-[1.15fr_.75fr_.75fr_.9fr]">
                <div>
                    <a href="{{ route('home') }}" class="text-4xl font-black tracking-tight">K<span class="text-violet-300">Store</span></a>
                    <p class="mt-4 max-w-sm text-sm leading-7 text-slate-300">Compra computadores, celulares, consolas, audio y accesorios gaming con checkout rapido, pagos seguros, inventario real y soporte local.</p>
                    <div class="mt-6 grid max-w-md grid-cols-2 gap-3 text-xs font-black sm:grid-cols-4">
                        <span class="rounded-2xl bg-white/10 px-3 py-3 text-center">COP</span>
                        <span class="rounded-2xl bg-white/10 px-3 py-3 text-center">Factura</span>
                        <span class="rounded-2xl bg-white/10 px-3 py-3 text-center">Garantia</span>
                        <span class="rounded-2xl bg-white/10 px-3 py-3 text-center">Soporte</span>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-black uppercase tracking-[.18em] text-violet-200">Tienda</h3>
                    <div class="mt-5 grid gap-3 text-sm text-slate-300">
                        <a class="transition hover:text-white" href="{{ route('products.index') }}">Catalogo</a>
                        <a class="transition hover:text-white" href="{{ route('products.index', ['sort' => 'popular']) }}">Ofertas destacadas</a>
                        <a class="transition hover:text-white" href="{{ route('products.index', ['sort' => 'recent']) }}">Novedades</a>
                        <a class="transition hover:text-white" href="{{ route('cart.show') }}">Carrito</a>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-black uppercase tracking-[.18em] text-violet-200">Cuenta</h3>
                    <div class="mt-5 grid gap-3 text-sm text-slate-300">
                        @guest
                            <a class="transition hover:text-white" href="{{ route('login') }}">Iniciar sesion</a>
                            <a class="transition hover:text-white" href="{{ route('register') }}">Crear cuenta</a>
                        @else
                            <a class="transition hover:text-white" href="{{ route('profile.orders') }}">Mis pedidos</a>
                            <a class="transition hover:text-white" href="{{ route('profile.wishlist') }}">Wishlist</a>
                        @endguest
                        <a class="transition hover:text-white" href="{{ route('sitemap') }}">Sitemap</a>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-black uppercase tracking-[.18em] text-violet-200">Soporte</h3>
                    <div class="mt-5 space-y-4 text-sm text-slate-300">
                        <p>soporte@kstore.com</p>
                        <p>Bogota, Colombia</p>
                        <p>Lunes a viernes · 8:00 a.m. - 6:00 p.m.</p>
                        <p class="rounded-2xl border border-white/10 bg-white/5 p-4">Envio gratis desde {{ \App\Support\Currency::cop(300000) }} y factura digital imprimible en cada compra.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-white/10 py-6 text-sm text-slate-400 md:flex-row md:items-center md:justify-between">
                <p class="font-semibold">KStore (c) {{ date('Y') }}. Todos los derechos reservados.</p>
                <p>Precios expresados en pesos colombianos COP.</p>
            </div>
        </div>
    </footer>
</body>
</html>
