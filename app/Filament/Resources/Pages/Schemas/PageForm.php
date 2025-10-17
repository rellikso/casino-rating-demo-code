<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        if (is_array($locales)) {
            foreach ($locales as $locale) {
                $translationTabs[] = Tab::make(ucfirst($locale))
                    ->schema([
                        TextInput::make("translations.{$locale}.title")
                            ->label(__('forms.fields.title'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make("translations.{$locale}.slug")
                            ->label(__('forms.fields.slug'))
                            ->required()
                            ->maxLength(255),
                        RichEditor::make("translations.{$locale}.content")
                            ->label(__('forms.fields.content'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2);
            }
        }

        return $schema
            ->components([
                Tabs::make('Translations')
                    ->tabs($translationTabs)
                    ->columnSpanFull(),

                Toggle::make('active')
                    ->label(__('forms.fields.active'))
                    ->default(true),
            ])
            ->columns(1);
    }
}
