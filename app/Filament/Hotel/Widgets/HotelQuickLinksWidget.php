<?php

namespace App\Filament\Hotel\Widgets;

use App\Filament\Hotel\Resources\Contacts\ContactResource;
use App\Filament\Hotel\Resources\GalleryItems\GalleryItemResource;
use App\Filament\Hotel\Resources\Rooms\RoomResource;
use App\Models\Hotel\Contact;
use Filament\Widgets\Widget;

class HotelQuickLinksWidget extends Widget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    /**
     * @var view-string
     */
    protected string $view = 'filament.hotel.widgets.hotel-quick-links-widget';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $contact = Contact::query()->active()->first();

        return [
            'homeUrl' => route('hotel.home'),
            'roomsUrl' => route('hotel.rooms'),
            'createRoomUrl' => RoomResource::getUrl('create'),
            'createGalleryUrl' => GalleryItemResource::getUrl('create'),
            'contactUrl' => $contact
                ? ContactResource::getUrl('edit', ['record' => $contact])
                : ContactResource::getUrl('index'),
            'contact' => $contact,
        ];
    }
}
