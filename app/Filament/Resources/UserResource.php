<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Usuarios';
    public static function form(Form $form): Form { return $form->schema([TextInput::make('name')->required(), TextInput::make('email')->email()->required()->unique(ignoreRecord: true), TextInput::make('phone'), TextInput::make('password')->password()->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)->dehydrated(fn ($state) => filled($state)), Select::make('roles')->relationship('roles', 'name')->multiple()->preload()]); }
    public static function table(Table $table): Table { return $table->columns([TextColumn::make('name')->searchable(), TextColumn::make('email')->searchable(), TextColumn::make('roles.name')->badge(), TextColumn::make('orders_count')->counts('orders'), TextColumn::make('created_at')->date()])->actions([EditAction::make()]); }
    public static function getPages(): array { return ['index'=>Pages\ListUsers::route('/'), 'create'=>Pages\CreateUser::route('/create'), 'edit'=>Pages\EditUser::route('/{record}/edit')]; }
}
