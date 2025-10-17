<?php

namespace App\Filament\Resources\FooterBlocks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class FooterBlocksForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.title")->label(__('forms.fields.title')),
                    RichEditor::make("translations.{$locale}.text")->label(__('forms.fields.description')),
                ]);
        }

        return $schema->schema([
            Select::make('footer_block_type_id')
                ->label(__('forms.fields.footer_block_type'))
                ->relationship('footerBlockType', 'id')
                ->getOptionLabelFromRecordUsing(function ($record) {
                    return $record->translations
                        ->where('locale', app()->getLocale())
                        ->first()
                        ?->title;
                })
                ->searchable()
                ->preload()
                ->required(),

            FileUpload::make('icon')
                ->label(__('forms.fields.icon'))
                ->rules(['image']),

            TextInput::make('sort_order')
                ->label(__('forms.fields.sort_order'))
                ->numeric()
                ->default(0),

            Tabs::make(__('forms.fields.translations'))
                ->tabs($translationTabs),

            Toggle::make('is_block_description')
                ->label(__('forms.fields.is_block_description')),

            Toggle::make('active')
                ->label(__('forms.fields.active'))
                ->default(true),
        ])
            ->columns(1);
    }
}
