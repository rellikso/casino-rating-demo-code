<?php

namespace App\Filament\Resources\BonusBadges\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class BonusBadgeForm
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

                Select::make('bonus_ids')
                    ->relationship('bonuses', 'id')
                    ->label(__('forms.fields.bonus'))
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),

                Toggle::make('active')
                    ->label(__('forms.fields.active'))
                    ->default(true),
            ])
            ->columns(1);
    }
}
