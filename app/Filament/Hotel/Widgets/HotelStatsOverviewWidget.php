<?php

namespace App\Filament\Hotel\Widgets;

use App\Enums\Role;
use App\Filament\Hotel\Resources\Contacts\ContactResource;
use App\Filament\Hotel\Resources\GalleryItems\GalleryItemResource;
use App\Filament\Hotel\Resources\Rooms\RoomResource;
use App\Filament\Hotel\Resources\Users\UserResource;
use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\Room;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HotelStatsOverviewWidget extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $totalRooms = Room::query()->count();
        $activeRooms = Room::query()->active()->count();

        $totalGallery = GalleryItem::query()->count();
        $activeGallery = GalleryItem::query()->active()->count();
        $featuredGallery = GalleryItem::query()->active()->where('is_featured', true)->count();

        $contact = Contact::query()->active()->first();

        $stats = [
            Stat::make('Active Rooms', "{$activeRooms} / {$totalRooms}")
                ->description('Published on the Rooms page')
                ->descriptionIcon(Heroicon::OutlinedHomeModern)
                ->color($activeRooms > 0 ? 'success' : 'warning')
                ->url(RoomResource::getUrl('index')),
            Stat::make('Little Moments', "{$activeGallery} / {$totalGallery}")
                ->description("{$featuredGallery} featured on homepage")
                ->descriptionIcon(Heroicon::OutlinedPhoto)
                ->color($activeGallery > 0 ? 'info' : 'warning')
                ->url(GalleryItemResource::getUrl('index')),
            Stat::make('Contact & Map', $contact ? 'Active' : 'Missing')
                ->description($contact?->whatsapp_number ? "WhatsApp +{$contact->whatsapp_number}" : 'Configure WhatsApp & map')
                ->descriptionIcon(Heroicon::OutlinedPhone)
                ->color($contact ? 'success' : 'warning')
                ->url($contact ? ContactResource::getUrl('edit', ['record' => $contact]) : ContactResource::getUrl('index')),
        ];

        if (auth()->user()?->role === Role::SuperAdmin) {
            $totalUsers = User::query()->count();
            $hotelCount = User::query()->where('role', Role::Hotel)->count();
            $restaurantCount = User::query()->where('role', Role::Restaurant)->count();

            $stats[] = Stat::make('Admin Accounts', (string) $totalUsers)
                ->description("{$hotelCount} Hotel · {$restaurantCount} Restaurant")
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('primary')
                ->url(UserResource::getUrl('index'));
        }

        return $stats;
    }
}
