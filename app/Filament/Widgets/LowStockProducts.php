<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProducts extends TableWidget
{
    protected static ?string $heading = 'Inventario critico';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'xl' => 3,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query(Product::query()->with('category')->orderBy('stock')->limit(8))
            ->columns([
                TextColumn::make('name')->label('Producto')->searchable()->weight('bold')->limit(32),
                TextColumn::make('category.name')->label('Categoria')->badge(),
                TextColumn::make('stock')->label('Stock')->badge()->color(fn (int $state): string => $state <= 5 ? 'danger' : ($state <= 10 ? 'warning' : 'success')),
                TextColumn::make('price')->label('Precio')->money('COP'),
            ])
            ->paginated(false);
    }
}
