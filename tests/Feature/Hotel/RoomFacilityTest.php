<?php

use App\Enums\FilamentPanel;
use App\Enums\Role;
use App\Filament\Hotel\Resources\RoomFacilities\Pages\CreateRoomFacility;
use App\Filament\Hotel\Resources\RoomFacilities\Pages\EditRoomFacility;
use App\Filament\Hotel\Resources\RoomFacilities\Pages\ListRoomFacilities;
use App\Filament\Hotel\Resources\Rooms\Pages\EditRoom;
use App\Filament\Hotel\Resources\Rooms\RelationManagers\FacilitiesRelationManager;
use App\Models\Hotel\Room;
use App\Models\Hotel\RoomFacility;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('rooms page links to room detail page and room detail renders hero and active facilities in order', function () {
    $room = Room::factory()->create([
        'name' => 'Ocean Breeze Bungalow',
        'description' => 'A serene coastal bungalow steps from the sea.',
        'is_active' => true,
    ]);

    RoomFacility::factory()->create([
        'room_id' => $room->id,
        'title' => 'Private Terrace',
        'description' => 'Morning coffee overlooking the garden.',
        'image' => 'hotel/room-facilities/terrace.jpg',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    RoomFacility::factory()->create([
        'room_id' => $room->id,
        'title' => 'King Teak Bed',
        'description' => 'Comfortable bedding with natural wood accents.',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    RoomFacility::factory()->create([
        'room_id' => $room->id,
        'title' => 'Hidden Maintenance Facility',
        'sort_order' => 3,
        'is_active' => false,
    ]);

    $this->get('http://'.config('domain.hotel').'/rooms')
        ->assertSuccessful()
        ->assertSee(route('hotel.room', $room), false);

    $this->get('http://'.config('domain.hotel').'/room/'.$room->id)
        ->assertSuccessful()
        ->assertSee('Ocean Breeze Bungalow')
        ->assertSee('A serene coastal bungalow steps from the sea.')
        ->assertSeeInOrder(['King Teak Bed', 'Private Terrace'])
        ->assertSee(Storage::disk('public')->url('hotel/room-facilities/terrace.jpg'))
        ->assertDontSee('Hidden Maintenance Facility');
});

test('inactive room detail page returns 404', function () {
    $room = Room::factory()->create([
        'is_active' => false,
    ]);

    $this->get('http://'.config('domain.hotel').'/room/'.$room->id)
        ->assertNotFound();
});

test('hotel sitemap includes active room detail pages and excludes inactive rooms', function () {
    $activeRoom = Room::factory()->create(['is_active' => true]);
    $inactiveRoom = Room::factory()->create(['is_active' => false]);

    $this->get('http://'.config('domain.hotel').'/sitemap.xml')
        ->assertSuccessful()
        ->assertSee(route('hotel.room', $activeRoom), false)
        ->assertDontSee(route('hotel.room', $inactiveRoom), false);
});

test('hotel admin can list, create, and edit room facilities via resource and relation manager', function () {
    Storage::fake('public');

    $user = User::factory()->create(['role' => Role::Hotel]);
    $this->actingAs($user);

    Filament::setCurrentPanel(
        Filament::getPanel(FilamentPanel::HotelPanelId->value)
    );

    $room = Room::factory()->create(['name' => 'Garden Villa']);
    $facility = RoomFacility::factory()->create([
        'room_id' => $room->id,
        'title' => 'Rain Shower',
    ]);

    Livewire::test(ListRoomFacilities::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$facility]);

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    $image = UploadedFile::fake()->createWithContent('terrace.png', $tinyPng);

    Livewire::test(CreateRoomFacility::class)
        ->fillForm([
            'room_id' => $room->id,
            'title' => 'Outdoor Bathtub',
            'description' => 'Stone soaking tub surrounded by tropical plants.',
            'image' => $image,
            'image_alt' => 'Stone outdoor bathtub',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $created = RoomFacility::query()->where('title', 'Outdoor Bathtub')->first();
    expect($created)->not->toBeNull();
    expect($created->image)->not->toBeNull();
    Storage::disk('public')->assertExists($created->image);

    Livewire::test(EditRoomFacility::class, ['record' => $created->getKey()])
        ->fillForm([
            'title' => 'Outdoor Stone Bathtub',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($created->fresh()->title)->toBe('Outdoor Stone Bathtub');

    Livewire::test(FacilitiesRelationManager::class, [
        'ownerRecord' => $room,
        'pageClass' => EditRoom::class,
    ])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$facility, $created]);
});
