<?php

namespace App\Filament\Hotel\Resources\RoomFacilities;

use App\Filament\Hotel\Resources\RoomFacilities\Pages\CreateRoomFacility;
use App\Filament\Hotel\Resources\RoomFacilities\Pages\EditRoomFacility;
use App\Filament\Hotel\Resources\RoomFacilities\Pages\ListRoomFacilities;
use App\Filament\Hotel\Resources\RoomFacilities\Schemas\RoomFacilityForm;
use App\Filament\Hotel\Resources\RoomFacilities\Tables\RoomFacilitiesTable;
use App\Models\Hotel\RoomFacility;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RoomFacilityResource extends Resource
{
    protected static ?string $model = RoomFacility::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Akomodasi';

    protected static ?string $navigationLabel = 'Fasilitas Kamar';

    protected static ?string $modelLabel = 'Fasilitas Kamar';

    protected static ?string $pluralModelLabel = 'Fasilitas Kamar';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return RoomFacilityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoomFacilitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoomFacilities::route('/'),
            'create' => CreateRoomFacility::route('/create'),
            'edit' => EditRoomFacility::route('/{record}/edit'),
        ];
    }
}
