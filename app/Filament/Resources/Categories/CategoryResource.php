<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Categories\Schemas\CategoryForm;
use App\Filament\Resources\Categories\Tables\CategoriesTable;
use App\Models\Category;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.category.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.category.plural');
    }

    public static function mutateFormDataBeforeFill(array $data): array
    {
        $filterValue = $data['filter_value'];

        if (str_starts_with($data['filter_field'], 'rel:') && is_string($filterValue)) {
            $data['filter_value'] = json_decode($filterValue, true);
        }

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        if (str_starts_with($data['filter_field'], 'rel:')) {
            $data['filter_value'] = json_encode($data['filter_value']);
        }

        return $data;
    }
}
