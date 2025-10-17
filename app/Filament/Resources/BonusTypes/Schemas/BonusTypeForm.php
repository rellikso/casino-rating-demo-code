<?php

namespace App\Filament\Resources\BonusTypes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class BonusTypeForm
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
            TextInput::make('system_name')
                ->label(__('forms.fields.system_name'))
                ->regex('/^[a-z0-9-]+$/')
                ->unique(ignoreRecord: true)
                ->nullable(),

            FileUpload::make('icon')
                ->label(__('forms.fields.icon'))
                ->rules(['image'])
                ->columnSpanFull(),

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
