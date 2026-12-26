<?php

namespace App\Filament\Hotel\Resources\RoomFacilities\Pages;

use App\Filament\Hotel\Resources\RoomFacilities\RoomFacilityResource;
use Filament\Resources\Pages\EditRecord;

class EditRoomFacility extends EditRecord
{
    protected static string $resource = RoomFacilityResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
