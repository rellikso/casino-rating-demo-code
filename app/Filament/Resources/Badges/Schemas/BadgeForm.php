<?php

namespace App\Filament\Resources\Badges\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class BadgeForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        if (is_array($locales)) {
            foreach ($locales as $locale) {
                $translationTabs[] = Tabs\Tab::make(ucfirst($locale))
                    ->schema([
                        TextInput::make("translations.{$locale}.title")
                            ->label(__('forms.fields.title'))
                            ->required(),
                    ]);
            }
        }

        return $schema
            ->components([
                Tabs::make('Translations')
                    ->tabs($translationTabs)
                    ->columnSpanFull(),

                Select::make('casino_id')
                    ->relationship('casinos', 'name')
                    ->label(__('forms.fields.casino'))
                    ->searchable()
                    ->preload()
                    ->columnSpanFull()
                    ->required(),

                Toggle::make('active')
                    ->label(__('forms.fields.active'))
                    ->default(true),
            ])
            ->columns(1);
    }
}
