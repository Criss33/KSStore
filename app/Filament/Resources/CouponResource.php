<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Models\Coupon;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationLabel = 'Cupones';
    public static function form(Form $form): Form { return $form->schema([TextInput::make('code')->required(), Select::make('type')->options(['percentage'=>'Porcentaje','fixed'=>'Fijo'])->required(), TextInput::make('value')->numeric()->required(), TextInput::make('minimum_amount')->numeric(), TextInput::make('usage_limit')->numeric(), DateTimePicker::make('starts_at'), DateTimePicker::make('expires_at'), Toggle::make('is_active')->default(true)]); }
    public static function table(Table $table): Table { return $table->columns([TextColumn::make('code')->searchable(), TextColumn::make('type')->badge(), TextColumn::make('value'), TextColumn::make('used_count'), IconColumn::make('is_active')->boolean()])->actions([EditAction::make()]); }
    public static function getPages(): array { return ['index'=>Pages\ListCoupons::route('/'), 'create'=>Pages\CreateCoupon::route('/create'), 'edit'=>Pages\EditCoupon::route('/{record}/edit')]; }
}
