<?php

namespace App\Filament\Resources\FrequentlyAskedQuestions\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class FrequentlyAskedQuestionsForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.question")
                        ->label(__('forms.fields.question'))
                        ->required(),
                    RichEditor::make("translations.{$locale}.answer")
                        ->label(__('forms.fields.answer'))
                        ->required(),
                ]);
        }

        return $schema->schema([
            TextInput::make('sort_order')
                ->label(__('forms.fields.sort_order'))
                ->numeric()
                ->default(0)
                ->required(),

            Tabs::make(__('forms.fields.translations'))
                ->tabs($translationTabs),

            Toggle::make('active')
                ->label(__('forms.fields.active'))
                ->default(true)
                ->required(),
        ])
            ->columns(1);
    }
}
