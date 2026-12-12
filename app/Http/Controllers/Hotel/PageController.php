<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\Room;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('hotel.home', [
            'galleryItems' => GalleryItem::query()->active()->ordered()->get(),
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
}
