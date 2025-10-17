<?php

namespace App\Filament\Resources\BlacklistReasons\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class BlacklistReasonsForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.title")->label(__('forms.fields.title')),
                ]);

        }

        return $schema->schema([
            Tabs::make(__('forms.fields.translations'))
                ->tabs($translationTabs),
        ]);
    }
}
