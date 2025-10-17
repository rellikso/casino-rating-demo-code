<?php

namespace App\Filament\Resources\Languages\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class LanguageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('iso3')->label(__('forms.fields.iso3'))->required()->unique(ignoreRecord: true),
        ]);
    }
}
