<?php

namespace App\Filament\Hotel\Resources\GalleryItems;

use App\Filament\Hotel\Resources\GalleryItems\Pages\CreateGalleryItem;
use App\Filament\Hotel\Resources\GalleryItems\Pages\EditGalleryItem;
use App\Filament\Hotel\Resources\GalleryItems\Pages\ListGalleryItems;
use App\Filament\Hotel\Resources\GalleryItems\Schemas\GalleryItemForm;
use App\Filament\Hotel\Resources\GalleryItems\Tables\GalleryItemsTable;
use App\Models\Hotel\GalleryItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GalleryItemResource extends Resource
{
    protected static ?string $model = GalleryItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?string $navigationLabel = 'Gallery';

    protected static ?string $modelLabel = 'Gallery Item';

    protected static ?string $pluralModelLabel = 'Gallery Items';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return GalleryItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GalleryItemsTable::configure($table);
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
            'index' => ListGalleryItems::route('/'),
            'create' => CreateGalleryItem::route('/create'),
            'edit' => EditGalleryItem::route('/{record}/edit'),
        ];
    }
}
