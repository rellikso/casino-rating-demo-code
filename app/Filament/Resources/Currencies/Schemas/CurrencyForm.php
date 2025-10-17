<?php

namespace App\Filament\Resources\Currencies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class CurrencyForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.name")->label(__('forms.fields.name'))->required(),
                ]);
        }

        return $schema->schema([
            TextInput::make('iso3')
                ->label(__('forms.fields.iso3'))
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(3),

            Tabs::make('Translations')
                ->tabs($translationTabs)
                ->columnSpanFull(),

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
