<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Ingresos ultimos 14 dias';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'xl' => 4,
    ];

    protected function getData(): array
    {
        $days = collect(range(13, 0))->map(fn ($day) => now()->subDays($day));

        return [
            'datasets' => [[
                'label' => 'Ingresos',
                'data' => $days->map(fn ($day) => (float) Order::whereDate('created_at', $day)->sum('total'))->all(),
                'borderColor' => '#6C4CF1',
                'backgroundColor' => 'rgba(108, 76, 241, .22)',
                'fill' => true,
                'tension' => .42,
            ], [
                'label' => 'Pedidos',
                'data' => $days->map(fn ($day) => (int) Order::whereDate('created_at', $day)->count())->all(),
                'borderColor' => '#0EA5E9',
                'backgroundColor' => 'rgba(14, 165, 233, .14)',
                'fill' => true,
                'tension' => .42,
            ]],
            'labels' => $days->map(fn ($day) => $day->format('d M'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
