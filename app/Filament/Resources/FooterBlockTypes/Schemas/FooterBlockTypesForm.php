<?php

namespace App\Filament\Resources\FooterBlockTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class FooterBlockTypesForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.title")->label(__('forms.fields.title'))->required(),
                ]);

        }

        return $schema->schema([
            TextInput::make('system_name')
                ->label(__('forms.fields.system_name'))
                ->regex('/^[a-z0-9-]+$/')
                ->unique(ignoreRecord: true)
                ->nullable(),

            Tabs::make(__('forms.fields.translations'))
                ->tabs($translationTabs)
                ->columnSpanFull(),
        ]);
    }
}
