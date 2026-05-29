<x-layouts.app title="Entrar | KStore">
    <section class="mx-auto grid max-w-5xl items-center gap-8 px-4 py-14 md:grid-cols-2">
        <img class="hidden h-[520px] w-full rounded-[34px] object-cover soft md:block" src="https://images.unsplash.com/photo-1550009158-9ebf69173e03?auto=format&fit=crop&w=1200&q=88" alt="KStore login">
        <form method="POST" action="{{ route('login.store') }}" class="rounded-[30px] bg-white p-8 soft dark:bg-white/5">@csrf
            <h1 class="text-4xl font-black">Bienvenido</h1><p class="mt-2 text-slate-500">Accede a tus pedidos, wishlist y checkout rapido.</p>
            <label class="mt-6 block text-sm font-bold">Email<input name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-transparent" required></label>
            <label class="mt-4 block text-sm font-bold">Password<input name="password" type="password" class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-transparent" required></label>
            @error('email')<p class="mt-3 text-sm font-bold text-red-500">{{ $message }}</p>@enderror
            <button class="mt-6 w-full rounded-full bg-violetx px-6 py-4 font-black text-white">Entrar</button>
            <div class="mt-5 flex justify-between text-sm font-bold"><a class="text-violetx" href="{{ route('register') }}">Crear cuenta</a><a href="{{ route('password.request') }}">Recuperar password</a></div>
        </form>
    </section>
</x-layouts.app>
