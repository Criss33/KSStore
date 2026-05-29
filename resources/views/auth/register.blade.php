<x-layouts.app title="Registro | KStore">
    <section class="mx-auto max-w-xl px-4 py-14">
        <form method="POST" action="{{ route('register.store') }}" class="rounded-[30px] bg-white p-8 soft dark:bg-white/5">@csrf
            <h1 class="text-4xl font-black">Crear cuenta</h1>
            <label class="mt-6 block text-sm font-bold">Nombre<input name="name" value="{{ old('name') }}" class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-transparent" required></label>
            <label class="mt-4 block text-sm font-bold">Email<input name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-transparent" required></label>
            <label class="mt-4 block text-sm font-bold">Password<input name="password" type="password" class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-transparent" required></label>
            <label class="mt-4 block text-sm font-bold">Confirmar password<input name="password_confirmation" type="password" class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-transparent" required></label>
            @if($errors->any())<p class="mt-3 text-sm font-bold text-red-500">{{ $errors->first() }}</p>@endif
            <button class="mt-6 w-full rounded-full bg-violetx px-6 py-4 font-black text-white">Crear cuenta</button>
        </form>
    </section>
</x-layouts.app>
