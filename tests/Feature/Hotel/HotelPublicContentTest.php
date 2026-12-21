<?php

use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\Room;
use Database\Seeders\HotelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('hotel seeder populates default rooms, gallery items, and contact info on public pages', function () {
    $this->seed(HotelSeeder::class);

    $homeResponse = $this->get('http://'.config('domain.hotel').'/');
    $homeResponse->assertSuccessful()
        ->assertSee('01 / COASTAL MOMENTS')
        ->assertSee('Slow days by the sea')
        ->assertSee('Discover North Bali')
        ->assertSee('https://wa.me/6281339748844')
        ->assertSee('1000 Dream Bungalow · Lovina, North Bali, Indonesia');

    $roomsResponse = $this->get('http://'.config('domain.hotel').'/rooms');
    $roomsResponse->assertSuccessful()
        ->assertSee('Bungalow One')
        ->assertSee('Bungalow Two')
        ->assertSee('Bungalow Three');
});

test('public hotel pages respect active flags, sort order, local storage images, and dynamic contact info', function () {
    Room::factory()->create([
        'collection_label' => 'ROOM COLLECTION · 02',
        'name' => 'Garden Suite',
        'image' => 'hotel/rooms/garden-suite.jpg',
        'sort_order' => 2,
        'is_active' => true,
    ]);
    Room::factory()->create([
        'collection_label' => 'ROOM COLLECTION · 01',
        'name' => 'Ocean Suite',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    Room::factory()->create([
        'name' => 'Hidden Bungalow',
        'is_active' => false,
    ]);

    GalleryItem::factory()->create([
        'eyebrow' => '01 / SUNRISE',
        'title' => 'Morning Calm',
        'image' => 'hotel/gallery/morning-calm.jpg',
        'is_featured' => true,
        'sort_order' => 1,
        'is_active' => true,
    ]);
    GalleryItem::factory()->create([
        'eyebrow' => '02 / HIDDEN',
        'title' => 'Draft Moment',
        'is_active' => false,
    ]);

    Contact::factory()->create([
        'whatsapp_number' => '+62 812-0000-9999',
        'address' => 'Pemaron Beach Road, Lovina',
        'contact_title' => 'Book your coastal stay today.',
        'contact_cta_label' => 'Chat on WhatsApp',
        'is_active' => true,
    ]);

    $homeResponse = $this->get('http://'.config('domain.hotel').'/');
    $homeResponse->assertSuccessful()
        ->assertSee('Morning Calm')
        ->assertSee(Storage::disk('public')->url('hotel/gallery/morning-calm.jpg'))
        ->assertDontSee('Draft Moment')
        ->assertSee('https://wa.me/6281200009999')
        ->assertSee('Pemaron Beach Road, Lovina')
        ->assertSee('Book your coastal stay today.')
        ->assertSee('Chat on WhatsApp');

    $roomsResponse = $this->get('http://'.config('domain.hotel').'/rooms');
    $roomsResponse->assertSuccessful()
        ->assertSeeInOrder(['Ocean Suite', 'Garden Suite'])
        ->assertSee(Storage::disk('public')->url('hotel/rooms/garden-suite.jpg'))
        ->assertDontSee('Hidden Bungalow');
});
