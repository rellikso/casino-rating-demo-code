<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tabs\Tab::make(ucfirst($locale))
                ->schema([
                    RichEditor::make('translations.'.$locale.'.text')
                        ->label(__('forms.fields.text'))
                        ->required(),
                ])
                ->columns(1);
        }

        return $schema
            ->components([
                Select::make('position_id')
                    ->label(__('forms.fields.position'))
                    ->relationship('position', 'name')
                    ->getOptionLabelFromRecordUsing(function ($record) {
                        return $record->translations
                            ->where('locale', app()->getLocale())
                            ->first()
                            ?->name;
                    })
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('casino_id')
                    ->label(__('forms.fields.casino'))
                    ->relationship('casino', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                FileUpload::make('image')
                    ->label(__('forms.fields.image'))
                    ->required()
                    ->rules(['image']),

                DateTimePicker::make('expires_at')
                    ->label(__('forms.fields.expires_at'))
                    ->nullable(),

                Toggle::make('active')
                    ->label(__('forms.fields.active'))
                    ->default(false),

                Tabs::make('Translations')
                    ->tabs($translationTabs)
                    ->columnSpanFull(),
            ]);
    }
}
