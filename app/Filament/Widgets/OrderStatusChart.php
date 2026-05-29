<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Pedidos por estado';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'xl' => 2,
    ];

    protected function getData(): array
    {
        $statuses = ['pending' => 'Pendientes', 'processing' => 'Procesando', 'shipped' => 'Enviados', 'completed' => 'Completados', 'cancelled' => 'Cancelados'];

        return [
            'datasets' => [[
                'data' => collect(array_keys($statuses))->map(fn ($status) => Order::where('status', $status)->count())->all(),
                'backgroundColor' => ['#F59E0B', '#6C4CF1', '#0EA5E9', '#10B981', '#F43F5E'],
                'borderWidth' => 0,
            ]],
            'labels' => array_values($statuses),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
