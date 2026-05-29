<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Pedidos';
    public static function form(Form $form): Form { return $form->schema([Select::make('status')->options(['pending'=>'Pendiente','processing'=>'Procesando','shipped'=>'Enviado','completed'=>'Completado','cancelled'=>'Cancelado'])->required(), Select::make('payment_status')->options(['pending'=>'Pendiente','paid'=>'Pagado','failed'=>'Fallido','refunded'=>'Devuelto'])->required(), Textarea::make('notes')]); }
    public static function table(Table $table): Table { return $table->columns([TextColumn::make('order_number')->searchable(), TextColumn::make('user.email'), TextColumn::make('status')->badge(), TextColumn::make('payment_status')->badge(), TextColumn::make('total')->money('COP')->sortable(), TextColumn::make('created_at')->dateTime()])->actions([EditAction::make()])->defaultSort('created_at', 'desc'); }
    public static function getPages(): array { return ['index'=>Pages\ListOrders::route('/'), 'edit'=>Pages\EditOrder::route('/{record}/edit')]; }
}
