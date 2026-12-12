<?php

namespace App\Filament\Restaurant\Resources\MenuItems;

use App\Filament\Restaurant\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Restaurant\Resources\MenuItems\Pages\EditMenuItem;
use App\Filament\Restaurant\Resources\MenuItems\Pages\ListMenuItems;
use App\Filament\Restaurant\Resources\MenuItems\Schemas\MenuItemForm;
use App\Filament\Restaurant\Resources\MenuItems\Tables\MenuItemsTable;
use App\Models\Restaurant\MenuItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?string $navigationLabel = 'Menu Hidangan';

    protected static ?string $modelLabel = 'Menu Hidangan';

    protected static ?string $pluralModelLabel = 'Menu Hidangan';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MenuItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MenuItemsTable::configure($table);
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
            'index' => ListMenuItems::route('/'),
            'create' => CreateMenuItem::route('/create'),
            'edit' => EditMenuItem::route('/{record}/edit'),
        ];
    }
}
