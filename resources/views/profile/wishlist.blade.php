<x-layouts.app title="Wishlist | KStore">
    <section class="mx-auto max-w-7xl px-4 py-10 lg:px-8">
        <h1 class="mb-6 text-4xl font-black">Wishlist</h1>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@forelse($items as $item)<x-product-card :product="$item->product" />@empty<div class="col-span-full rounded-[26px] bg-white p-10 text-center soft dark:bg-white/5">Guarda tus productos favoritos para despues.</div>@endforelse</div>
    </section>
</x-layouts.app>
