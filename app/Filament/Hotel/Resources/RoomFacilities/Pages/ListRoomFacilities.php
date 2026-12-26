<?php

namespace App\Filament\Hotel\Resources\RoomFacilities\Pages;

use App\Filament\Hotel\Resources\RoomFacilities\RoomFacilityResource;
use App\Models\Hotel\Room;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListRoomFacilities extends ListRecords
{
    protected static string $resource = RoomFacilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [
            'all' => Tab::make('Semua'),
        ];

        foreach (Room::query()->ordered()->get() as $room) {
            $tabs['room_'.$room->id] = Tab::make($room->name)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('room_id', $room->id));
        }

        return $tabs;
    }
}
