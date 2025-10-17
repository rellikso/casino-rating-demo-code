<?php

namespace App\Filament\Resources\BannerPositions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class BannerPositionForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tabs\Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make('translations.'.$locale.'.name')
                        ->label(__('forms.fields.name'))
                        ->required(),
                ])
                ->columns(1);
        }

        return $schema
            ->components([
                TextInput::make('slug')
                    ->label(__('forms.fields.slug'))
                    ->required()
                    ->unique(ignoreRecord: true),

                Tabs::make('Translations')
                    ->tabs($translationTabs)
                    ->columnSpanFull(),
            ]);
    }
}
