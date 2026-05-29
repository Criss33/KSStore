<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopProducts extends TableWidget
{
    protected static ?string $heading = 'Top productos';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'xl' => 3,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->query($this->query())
            ->columns([
                TextColumn::make('name')->label('Producto')->weight('bold')->searchable()->limit(34),
                TextColumn::make('category.name')->label('Categoria')->badge(),
                TextColumn::make('rating')->label('Rating')->formatStateUsing(fn ($state) => number_format((float) $state, 1) . ' / 5'),
                TextColumn::make('sold_units')->label('Vendidos')->badge()->state(fn (Product $record) => (int) $record->sold_units),
                TextColumn::make('current_price')->label('Precio')->money('COP'),
            ])
            ->paginated(false);
    }

    protected function query(): Builder
    {
        return Product::query()
            ->with('category')
            ->select('products.*')
            ->selectSub(
                OrderItem::query()
                    ->selectRaw('COALESCE(SUM(quantity), 0)')
                    ->whereColumn('product_id', 'products.id'),
                'sold_units'
            )
            ->orderByDesc('sold_units')
            ->orderByDesc('rating')
            ->limit(8);
    }
}
