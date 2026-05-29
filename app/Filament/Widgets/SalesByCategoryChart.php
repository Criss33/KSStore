<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;

class SalesByCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Ingresos por categoria';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'xl' => 2,
    ];

    protected function getData(): array
    {
        $categories = Category::query()->with('products')->orderBy('sort_order')->get();

        $data = $categories->map(function (Category $category) {
            $productIds = $category->products->pluck('id');

            return (float) OrderItem::whereIn('product_id', $productIds)->sum('total');
        });

        return [
            'datasets' => [[
                'label' => 'Ingresos',
                'data' => $data->all(),
                'backgroundColor' => ['#6C4CF1', '#0EA5E9', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6', '#14B8A6', '#6366F1', '#84CC16', '#EC4899'],
                'borderRadius' => 10,
            ]],
            'labels' => $categories->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
