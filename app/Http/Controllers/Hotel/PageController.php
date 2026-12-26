<?php

namespace App\Http\Controllers\Hotel;

use App\Enums\HotelHomeSection;
use App\Http\Controllers\Controller;
use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\HomeSection;
use App\Models\Hotel\Room;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('hotel.home', [
            'heroSlides' => HomeSection::forSection(HotelHomeSection::Hero)->active()->ordered()->get(),
            'experienceCards' => HomeSection::forSection(HotelHomeSection::Experiences)->active()->ordered()->get(),
            'galleryItems' => GalleryItem::query()->active()->ordered()->get(),
            'storyContent' => HomeSection::forSection(HotelHomeSection::Story)->active()->first(),
            'featureItems' => HomeSection::forSection(HotelHomeSection::Features)->active()->ordered()->get(),
            'offerContent' => HomeSection::forSection(HotelHomeSection::Offer)->active()->first(),
            'contact' => Contact::query()->active()->first(),
        ]);
    }

    public function rooms(): View
    {
        return view('hotel.rooms', [
            'rooms' => Room::query()->active()->ordered()->get(),
            'contact' => Contact::query()->active()->first(),
        ]);
    }

    public function room(Room $room): View
    {
        abort_unless($room->is_active, 404);

        return view('hotel.room', [
            'room' => $room,
            'facilities' => $room->activeFacilities()->get(),
            'contact' => Contact::query()->active()->first(),
        ]);
    }
}
