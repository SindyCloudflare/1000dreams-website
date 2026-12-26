<?php

namespace App\Filament\Hotel\Resources\Rooms;

use App\Filament\Hotel\Resources\Rooms\Pages\CreateRoom;
use App\Filament\Hotel\Resources\Rooms\Pages\EditRoom;
use App\Filament\Hotel\Resources\Rooms\Pages\ListRooms;
use App\Filament\Hotel\Resources\Rooms\RelationManagers\FacilitiesRelationManager;
use App\Filament\Hotel\Resources\Rooms\Schemas\RoomForm;
use App\Filament\Hotel\Resources\Rooms\Tables\RoomsTable;
use App\Models\Hotel\Room;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static string|UnitEnum|null $navigationGroup = 'Akomodasi';

    protected static ?string $navigationLabel = 'Kamar';

    protected static ?string $modelLabel = 'Kamar';

    protected static ?string $pluralModelLabel = 'Kamar';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return RoomForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoomsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            FacilitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRooms::route('/'),
            'create' => CreateRoom::route('/create'),
            'edit' => EditRoom::route('/{record}/edit'),
        ];
    }
}
