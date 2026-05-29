<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class PaymentMethodsChart extends ChartWidget
{
    protected static ?string $heading = 'Metodos de pago';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'xl' => 2,
    ];

    protected function getData(): array
    {
        $methods = ['card' => 'Tarjeta', 'transfer' => 'Transferencia', 'cash' => 'Contra entrega'];

        return [
            'datasets' => [[
                'data' => collect(array_keys($methods))->map(fn ($method) => Order::where('payment_method', $method)->count())->all(),
                'backgroundColor' => ['#6C4CF1', '#0EA5E9', '#10B981'],
                'borderWidth' => 0,
            ]],
            'labels' => array_values($methods),
        ];
    }

    protected function getType(): string
    {
        return 'polarArea';
    }
}
