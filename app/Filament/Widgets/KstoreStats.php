<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Support\Currency;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KstoreStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $lastSevenDays = collect(range(6, 0))->map(fn (int $day) => now()->subDays($day));
        $revenue = (float) Order::sum('total');
        $todayRevenue = (float) Order::whereDate('created_at', today())->sum('total');
        $monthRevenue = (float) Order::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total');
        $averageOrder = (float) Order::avg('total');
        $soldProducts = (int) OrderItem::sum('quantity');
        $lowStock = Product::where('stock', '<=', 10)->count();
        $customers = User::role('customer')->count();
        $stockTotal = (int) Product::sum('stock');

        $revenueTrend = $lastSevenDays->map(fn ($day) => (float) Order::whereDate('created_at', $day)->sum('total'))->all();
        $ordersTrend = $lastSevenDays->map(fn ($day) => (int) Order::whereDate('created_at', $day)->count())->all();
        $soldTrend = $lastSevenDays->map(fn ($day) => (int) OrderItem::whereDate('created_at', $day)->sum('quantity'))->all();
        $customerTrend = $lastSevenDays->map(fn ($day) => (int) User::role('customer')->whereDate('created_at', $day)->count())->all();
        $lowStockByCategory = Product::query()
            ->selectRaw('category_id, COUNT(*) as total')
            ->where('stock', '<=', 10)
            ->groupBy('category_id')
            ->pluck('total')
            ->map(fn ($value) => (int) $value)
            ->values()
            ->pad(7, 0)
            ->take(7)
            ->all();
        $stockByCategory = Product::query()
            ->selectRaw('category_id, SUM(stock) as total')
            ->groupBy('category_id')
            ->pluck('total')
            ->map(fn ($value) => (int) $value)
            ->values()
            ->pad(7, 0)
            ->take(7)
            ->all();

        return [
            Stat::make('Ingresos', Currency::cop($revenue))
                ->description(Currency::cop($todayRevenue) . ' hoy - ' . Currency::cop($monthRevenue) . ' este mes')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart($revenueTrend)
                ->color('success'),
            Stat::make('Pedidos', Order::count())
                ->description(Currency::cop($averageOrder) . ' ticket promedio')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->chart($ordersTrend)
                ->color('primary'),
            Stat::make('Productos vendidos', $soldProducts)
                ->description('Unidades procesadas')
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->chart($soldTrend)
                ->color('info'),
            Stat::make('Inventario bajo', $lowStock)
                ->description(Product::count() . ' productos en catalogo')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->chart($lowStockByCategory)
                ->color($lowStock > 0 ? 'warning' : 'success'),
            Stat::make('Clientes', $customers)
                ->description(User::count() . ' usuarios totales')
                ->descriptionIcon('heroicon-m-users')
                ->chart($customerTrend)
                ->color('info'),
            Stat::make('Stock total', $stockTotal)
                ->description('Unidades disponibles')
                ->descriptionIcon('heroicon-m-cube')
                ->chart($stockByCategory)
                ->color('success'),
        ];
    }
}
