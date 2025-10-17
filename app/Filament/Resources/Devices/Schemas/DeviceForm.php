<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            FileUpload::make('logo')->label(__('forms.fields.logo'))->image(),
            TextInput::make('title')->label(__('forms.fields.title'))->required(),
        ])
            ->columns(1);
    }
}
