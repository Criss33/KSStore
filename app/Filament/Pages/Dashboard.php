<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\KstoreStats;
use App\Filament\Widgets\LowStockProducts;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\PaymentMethodsChart;
use App\Filament\Widgets\RecentOrders;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Filament\Widgets\TopProducts;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Centro de control';

    protected static string $view = 'filament.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            KstoreStats::class,
            RevenueChart::class,
            SalesByCategoryChart::class,
            OrderStatusChart::class,
            PaymentMethodsChart::class,
            RecentOrders::class,
            TopProducts::class,
            LowStockProducts::class,
        ];
    }

    public function getColumns(): int|string|array
    {
        return [
            'default' => 1,
            'lg' => 2,
            'xl' => 6,
        ];
    }
}
