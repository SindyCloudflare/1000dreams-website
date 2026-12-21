<?php

use App\Enums\FilamentPanel;
use App\Enums\Role;
use App\Filament\Hotel\Resources\Contacts\ContactResource;
use App\Filament\Hotel\Resources\Contacts\Pages\EditContact;
use App\Filament\Hotel\Resources\Contacts\Pages\ListContacts;
use App\Filament\Hotel\Resources\GalleryItems\Pages\CreateGalleryItem;
use App\Filament\Hotel\Resources\GalleryItems\Pages\EditGalleryItem;
use App\Filament\Hotel\Resources\GalleryItems\Pages\ListGalleryItems;
use App\Filament\Hotel\Resources\Rooms\Pages\CreateRoom;
use App\Filament\Hotel\Resources\Rooms\Pages\EditRoom;
use App\Filament\Hotel\Resources\Rooms\Pages\ListRooms;
use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\Room;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(
        Filament::getPanel(FilamentPanel::HotelPanelId->value)
    );
});

test('hotel and super admin users can access hotel resources while restaurant user cannot', function () {
    $hotelUser = User::factory()->create(['role' => Role::Hotel]);
    $superAdmin = User::factory()->create(['role' => Role::SuperAdmin]);
    $restaurantUser = User::factory()->create(['role' => Role::Restaurant]);

    $this->actingAs($restaurantUser)
        ->get('http://'.config('domain.hotel').'/manage')
        ->assertForbidden();

    foreach ([$hotelUser, $superAdmin] as $authorizedUser) {
        $this->actingAs($authorizedUser)
            ->get('http://'.config('domain.hotel').'/manage/rooms')
            ->assertSuccessful();

        $this->actingAs($authorizedUser)
            ->get('http://'.config('domain.hotel').'/manage/gallery-items')
            ->assertSuccessful();

        $this->actingAs($authorizedUser)
            ->get('http://'.config('domain.hotel').'/manage/contacts')
            ->assertSuccessful();
    }
});

test('hotel admin can list, create, and edit rooms with image upload', function () {
    Storage::fake('public');

    $user = User::factory()->create(['role' => Role::Hotel]);
    $this->actingAs($user);

    $existingRoom = Room::factory()->create(['name' => 'Existing Bungalow']);

    Livewire::test(ListRooms::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$existingRoom]);

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    $image = UploadedFile::fake()->createWithContent('villa.png', $tinyPng);

    Livewire::test(CreateRoom::class)
        ->fillForm([
            'collection_label' => 'ROOM COLLECTION · 04',
            'name' => 'Family Villa',
            'description' => 'Spacious coastal bungalow for families.',
            'cta_label' => 'Book this villa',
            'image' => $image,
            'image_alt' => 'Family Villa interior',
            'sort_order' => 4,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $createdRoom = Room::query()->where('name', 'Family Villa')->first();
    expect($createdRoom)->not->toBeNull();
    expect($createdRoom->image)->not->toBeNull();
    Storage::disk('public')->assertExists($createdRoom->image);

    Livewire::test(EditRoom::class, ['record' => $createdRoom->getKey()])
        ->fillForm([
            'name' => 'Family Villa Deluxe',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($createdRoom->fresh()->name)->toBe('Family Villa Deluxe');
});

test('hotel admin can list, create, and edit gallery items', function () {
    Storage::fake('public');

    $user = User::factory()->create(['role' => Role::Hotel]);
    $this->actingAs($user);

    $existingMoment = GalleryItem::factory()->create(['title' => 'Sunset Walk']);

    Livewire::test(ListGalleryItems::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$existingMoment]);

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    $image = UploadedFile::fake()->createWithContent('moment.png', $tinyPng);

    Livewire::test(CreateGalleryItem::class)
        ->fillForm([
            'eyebrow' => '05 / SUNSET',
            'title' => 'Golden Hour',
            'image' => $image,
            'image_alt' => 'Golden hour over Lovina beach',
            'is_featured' => true,
            'sort_order' => 5,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $createdMoment = GalleryItem::query()->where('title', 'Golden Hour')->first();
    expect($createdMoment)->not->toBeNull();
    Storage::disk('public')->assertExists($createdMoment->image);

    Livewire::test(EditGalleryItem::class, ['record' => $createdMoment->getKey()])
        ->fillForm([
            'title' => 'Golden Hour by the Sea',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($createdMoment->fresh()->title)->toBe('Golden Hour by the Sea');
});

test('hotel admin can manage singleton contact info without deleting it', function () {
    $user = User::factory()->create(['role' => Role::Hotel]);
    $this->actingAs($user);

    expect(ContactResource::canCreate())->toBeTrue();

    $contact = Contact::factory()->create();

    expect(ContactResource::canCreate())->toBeFalse()
        ->and(ContactResource::canDelete($contact))->toBeFalse()
        ->and(ContactResource::canDeleteAny())->toBeFalse();

    Livewire::test(ListContacts::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$contact]);

    Livewire::test(EditContact::class, ['record' => $contact->getKey()])
        ->fillForm([
            'whatsapp_number' => '628111222333',
            'address' => 'Lovina Coastline, North Bali',
            'contact_title' => 'Reach our Lovina team.',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($contact->fresh()->whatsapp_number)->toBe('628111222333')
        ->and($contact->fresh()->address)->toBe('Lovina Coastline, North Bali')
        ->and($contact->fresh()->contact_title)->toBe('Reach our Lovina team.');
});
