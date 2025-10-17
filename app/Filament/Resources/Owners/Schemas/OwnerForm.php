<?php

namespace App\Filament\Resources\Owners\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OwnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label(__('forms.fields.name'))
                ->required(),

            TextInput::make('sort_order')
                ->label(__('forms.fields.sort_order'))
                ->numeric()
                ->default(0)
                ->required(),

            Toggle::make('active')
                ->label(__('forms.fields.active'))
                ->default(true),
        ])
            ->columns(1);
    }
}
