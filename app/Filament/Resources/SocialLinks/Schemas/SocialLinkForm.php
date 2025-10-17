<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('title')
                ->label(__('forms.fields.title'))
                ->required()
                ->maxLength(255),

            TextInput::make('url')
                ->label(__('forms.fields.url'))
                ->required()
                ->url()
                ->maxLength(2048),

            FileUpload::make('logo')
                ->label(__('forms.fields.logo'))
                ->image(),

            TextInput::make('sort_order')
                ->label(__('forms.fields.sort_order'))
                ->numeric()
                ->default(1)
                ->required()
                ->minValue(1),

            Toggle::make('active')
                ->label(__('forms.fields.active'))
                ->default(true)
                ->required(),
        ])
            ->columns(1);
    }
}
