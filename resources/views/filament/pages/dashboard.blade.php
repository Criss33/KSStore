<x-filament-panels::page>
    <section class="kstore-hero">
        <div>
            <p class="kstore-eyebrow">KStore operations</p>
            <h2>Panel premium para vender tecnologia con precision.</h2>
            <p>Monitorea ingresos, pedidos, clientes, inventario y actividad reciente desde una vista ejecutiva.</p>
        </div>
        <div class="kstore-hero__actions">
            <a href="{{ route('filament.admin.resources.products.create') }}">Nuevo producto</a>
            <a href="{{ route('filament.admin.resources.orders.index') }}">Ver pedidos</a>
        </div>
    </section>

    <x-filament-widgets::widgets
        :columns="$this->getColumns()"
        :data="$this->getWidgetData()"
        :widgets="$this->getVisibleWidgets()"
    />
</x-filament-panels::page>
