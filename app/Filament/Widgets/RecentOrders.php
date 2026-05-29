<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentOrders extends TableWidget
{
    protected static ?string $heading = 'Pedidos recientes';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'xl' => 3,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->with('user')->latest()->limit(8))
            ->columns([
                TextColumn::make('order_number')->label('Pedido')->searchable()->weight('bold'),
                TextColumn::make('user.email')->label('Cliente')->placeholder('Invitado')->limit(24),
                TextColumn::make('status')->label('Estado')->badge()->colors([
                    'warning' => 'pending',
                    'info' => 'processing',
                    'success' => 'completed',
                    'danger' => 'cancelled',
                ]),
                TextColumn::make('total')->label('Total')->money('COP')->sortable(),
            ])
            ->paginated(false);
    }
}
