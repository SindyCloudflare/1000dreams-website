<?php

namespace App\Filament\Hotel\Resources\Rooms\RelationManagers;

use App\Filament\Hotel\Resources\RoomFacilities\Schemas\RoomFacilityForm;
use App\Filament\Hotel\Resources\RoomFacilities\Tables\RoomFacilitiesTable;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class FacilitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'facilities';

    protected static ?string $title = 'Fasilitas Kamar';

    protected static ?string $modelLabel = 'Fasilitas';

    protected static ?string $pluralModelLabel = 'Fasilitas';

    public function form(Schema $schema): Schema
    {
        return RoomFacilityForm::configure($schema, includeRoomSelect: false);
    }

    public function table(Table $table): Table
    {
        return RoomFacilitiesTable::configure($table, includeRoomColumn: false)
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
