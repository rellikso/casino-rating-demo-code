<?php

namespace App\Filament\Resources\PaymentSystems;

use App\Models\PaymentSystem;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentSystemResource extends Resource
{
    protected static ?string $model = PaymentSystem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            FileUpload::make('logo')->label(__('forms.fields.logo'))->image(),
            TextInput::make('title')->label(__('forms.fields.title'))->required(),
        ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label(__('tables.columns.logo'))
                    ->disk('public')
                    ->square(),

                TextColumn::make('title')->label(__('tables.columns.title'))->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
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
            'index' => Pages\ListPaymentSystems::route('/'),
            'create' => Pages\CreatePaymentSystem::route('/create'),
            'edit' => Pages\EditPaymentSystem::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.payment_system.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.payment_system.plural');
    }
}
