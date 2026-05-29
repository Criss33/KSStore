<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;
    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?string $navigationLabel = 'Reviews';
    public static function form(Form $form): Form { return $form->schema([Select::make('product_id')->relationship('product', 'name')->searchable()->required(), Select::make('user_id')->relationship('user', 'email')->searchable(), TextInput::make('rating')->numeric()->minValue(1)->maxValue(5)->required(), TextInput::make('title')->required(), Textarea::make('comment')->required(), Toggle::make('is_approved')->default(true)]); }
    public static function table(Table $table): Table { return $table->columns([TextColumn::make('product.name')->searchable(), TextColumn::make('user.email'), TextColumn::make('rating')->badge(), TextColumn::make('title'), IconColumn::make('is_approved')->boolean()])->actions([EditAction::make()]); }
    public static function getPages(): array { return ['index'=>Pages\ListReviews::route('/'), 'create'=>Pages\CreateReview::route('/create'), 'edit'=>Pages\EditReview::route('/{record}/edit')]; }
}
