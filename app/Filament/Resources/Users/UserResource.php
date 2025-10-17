<?php

namespace App\Filament\Resources\Users;

use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('name')->label(__('forms.fields.name'))->required(),
                Forms\Components\TextInput::make('email')->label(__('forms.fields.email'))->email()->required(),
                Forms\Components\TextInput::make('password')->label(__('forms.fields.password'))->password()->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label(__('tables.columns.name'))->searchable(),
                Tables\Columns\TextColumn::make('email')->label(__('tables.columns.email'))->searchable(),
                Tables\Columns\TextColumn::make('created_at')->label(__('tables.columns.created_at'))->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('updated_at')->label(__('tables.columns.updated_at'))->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.user.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.user.plural');
    }
}
