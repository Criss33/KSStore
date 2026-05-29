<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factura {{ $order->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print{.no-print{display:none!important}body{background:white!important}.invoice{box-shadow:none!important}}</style>
</head>
<body class="bg-slate-100 p-4 font-sans text-[#0B1023] md:p-10">
    <div class="invoice mx-auto max-w-4xl rounded-[28px] bg-white p-8 shadow-2xl shadow-slate-900/10">
        <div class="flex flex-col gap-6 border-b border-slate-200 pb-8 md:flex-row md:items-start md:justify-between">
            <div>
                <h1 class="text-4xl font-black">K<span class="text-[#6C4CF1]">Store</span></h1>
                <p class="mt-2 text-sm text-slate-500">Factura digital de venta</p>
                <p class="mt-1 text-sm text-slate-500">soporte@kstore.com · NIT 900.000.000-1</p>
            </div>
            <div class="text-left md:text-right">
                <p class="text-sm font-bold text-slate-500">Factura</p>
                <p class="text-2xl font-black">{{ $order->invoice_number }}</p>
                <p class="mt-2 text-sm text-slate-500">Pedido {{ $order->order_number }}</p>
                <p class="text-sm text-slate-500">{{ $order->invoiced_at?->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="grid gap-6 border-b border-slate-200 py-8 md:grid-cols-2">
            <div>
                <h2 class="font-black">Cliente</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $order->shipping_address['name'] ?? 'Cliente KStore' }}</p>
                <p class="text-sm text-slate-600">{{ $order->shipping_address['email'] ?? '' }}</p>
                <p class="text-sm text-slate-600">{{ $order->shipping_address['phone'] ?? '' }}</p>
            </div>
            <div>
                <h2 class="font-black">Direccion de envio</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $order->shipping_address['line_one'] ?? '' }}</p>
                <p class="text-sm text-slate-600">{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }}</p>
                <p class="text-sm text-slate-600">Metodo de pago: {{ ucfirst($order->payment_method) }}</p>
            </div>
        </div>

        <table class="mt-8 w-full text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500">
                    <th class="py-3">Producto</th>
                    <th class="py-3">SKU</th>
                    <th class="py-3 text-center">Cant.</th>
                    <th class="py-3 text-right">Unitario</th>
                    <th class="py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b border-slate-100">
                        <td class="py-4 font-bold">{{ $item->product_name }}</td>
                        <td class="py-4 text-slate-500">{{ $item->sku }}</td>
                        <td class="py-4 text-center">{{ $item->quantity }}</td>
                        <td class="py-4 text-right">{{ \App\Support\Currency::cop($item->unit_price) }}</td>
                        <td class="py-4 text-right font-bold">{{ \App\Support\Currency::cop($item->total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="ml-auto mt-8 max-w-sm space-y-3 text-sm">
            <p class="flex justify-between"><span>Subtotal</span><span>{{ \App\Support\Currency::cop($order->subtotal) }}</span></p>
            <p class="flex justify-between"><span>Descuento</span><span>-{{ \App\Support\Currency::cop($order->discount_total) }}</span></p>
            <p class="flex justify-between"><span>Envio</span><span>{{ \App\Support\Currency::cop($order->shipping_total) }}</span></p>
            <p class="flex justify-between"><span>Impuestos</span><span>{{ \App\Support\Currency::cop($order->tax_total) }}</span></p>
            <p class="flex justify-between border-t border-slate-200 pt-4 text-2xl font-black"><span>Total</span><span>{{ \App\Support\Currency::cop($order->total) }}</span></p>
        </div>

        <div class="no-print mt-10 flex flex-wrap justify-end gap-3">
            <a href="{{ route('checkout.success', ['order' => $order->order_number]) }}" class="rounded-full bg-slate-100 px-5 py-3 font-black">Volver al pedido</a>
            <button onclick="window.print()" class="rounded-full bg-[#6C4CF1] px-5 py-3 font-black text-white">Imprimir / Guardar PDF</button>
        </div>
    </div>
</body>
</html>
