<?php

namespace App\Filament\Hotel\Resources\RoomFacilities\Pages;

use App\Filament\Hotel\Resources\RoomFacilities\RoomFacilityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRoomFacility extends CreateRecord
{
    protected static string $resource = RoomFacilityResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
