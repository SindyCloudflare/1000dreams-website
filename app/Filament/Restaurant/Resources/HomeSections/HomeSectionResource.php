<?php

namespace App\Filament\Restaurant\Resources\HomeSections;

use App\Filament\Restaurant\Resources\HomeSections\Pages\CreateHomeSection;
use App\Filament\Restaurant\Resources\HomeSections\Pages\EditHomeSection;
use App\Filament\Restaurant\Resources\HomeSections\Pages\ListHomeSection;
use App\Filament\Restaurant\Resources\HomeSections\Schemas\HomeSectionForm;
use App\Filament\Restaurant\Resources\HomeSections\Tables\HomeSectionsTable;
use App\Models\Restaurant\HomeSection as HomeSectionModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HomeSectionResource extends Resource
{
    protected static ?string $model = HomeSectionModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?string $navigationLabel = 'Halaman Utama Restoran';

    protected static ?string $modelLabel = 'Bagian Halaman Utama Restoran';

    protected static ?string $pluralModelLabel = 'Bagian Halaman Utama Restoran';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'image_alt';

    public static function form(Schema $schema): Schema
    {
        return HomeSectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HomeSectionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomeSection::route('/'),
            'create' => CreateHomeSection::route('/create'),
            'edit' => EditHomeSection::route('/{record}/edit'),
        ];
    }

    public static function getGlobalSearchResultTitle($record): string
    {
        return $record->image_alt ?? $record->section->value;
    }
}
