<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip';
    protected static ?string $navigationLabel = 'Productos';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Producto')->columns(2)->schema([
                Select::make('category_id')->relationship('category', 'name')->required()->searchable(),
                TextInput::make('name')->required()->maxLength(180),
                TextInput::make('slug')->maxLength(180),
                TextInput::make('sku')->required()->unique(ignoreRecord: true),
                TextInput::make('short_description')->required()->columnSpanFull(),
                RichEditor::make('description')->required()->columnSpanFull(),
                TextInput::make('price')->numeric()->required()->prefix('COP $'),
                TextInput::make('discount_price')->numeric()->prefix('COP $'),
                TextInput::make('stock')->numeric()->required(),
                TextInput::make('rating')->numeric()->minValue(0)->maxValue(5),
                KeyValue::make('specifications')->columnSpanFull(),
                Toggle::make('is_featured'),
                Toggle::make('is_active')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('category.name')->badge(),
            TextColumn::make('price')->money('COP')->sortable(),
            TextColumn::make('stock')->sortable(),
            IconColumn::make('is_featured')->boolean(),
            IconColumn::make('is_active')->boolean(),
        ])->actions([EditAction::make()])->bulkActions([DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListProducts::route('/'), 'create' => Pages\CreateProduct::route('/create'), 'edit' => Pages\EditProduct::route('/{record}/edit')];
    }
}
