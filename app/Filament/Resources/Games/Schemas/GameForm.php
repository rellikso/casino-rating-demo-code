<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Models\GameType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            FileUpload::make('logo')->label(__('forms.fields.logo'))->image(),
            TextInput::make('title')->label(__('forms.fields.title'))->required(),
            Select::make('game_type_id')
                ->label(__('forms.fields.game_type'))
                ->options(GameType::all()->pluck('name', 'id'))
                ->searchable()
                ->preload()
                ->native(false),
        ])
            ->columns(1);
    }
}
