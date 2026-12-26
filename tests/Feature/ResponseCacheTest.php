<?php

use App\Models\Hotel\Room;
use App\Models\Hotel\RoomFacility;
use App\Models\Restaurant\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\ResponseCache\Facades\ResponseCache;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['responsecache.enabled' => true]);
    ResponseCache::clear();
});

test('public hotel and restaurant pages are cached and invalidated on model updates', function () {
    $room = Room::factory()->create([
        'name' => 'Initial Bungalow',
        'is_active' => true,
    ]);

    RoomFacility::factory()->create([
        'room_id' => $room->id,
        'title' => 'Initial Facility',
        'is_active' => true,
    ]);

    MenuItem::factory()->create([
        'name' => 'Initial Dish',
        'is_active' => true,
    ]);

    $roomDetailUrl = 'http://'.config('domain.hotel').'/room/'.$room->id;
    $restaurantHomeUrl = 'http://'.config('domain.restaurant').'/';

    $this->get($roomDetailUrl)
        ->assertSuccessful()
        ->assertSee('Initial Facility');

    $this->get($restaurantHomeUrl)
        ->assertSuccessful()
        ->assertSee('Initial Dish');

    // Quietly update DB without firing Eloquent events: cached responses should still be served
    $facility = $room->facilities()->first();
    $facility->title = 'Quietly Updated Facility';
    $facility->saveQuietly();

    $dish = MenuItem::query()->first();
    $dish->name = 'Quietly Updated Dish';
    $dish->saveQuietly();

    $this->get($roomDetailUrl)
        ->assertSuccessful()
        ->assertSee('Initial Facility')
        ->assertDontSee('Quietly Updated Facility');

    $this->get($restaurantHomeUrl)
        ->assertSuccessful()
        ->assertSee('Initial Dish')
        ->assertDontSee('Quietly Updated Dish');

    // Normal Eloquent update fires the observer and invalidates the cache
    $facility->update(['title' => 'Updated Facility']);

    $this->get($roomDetailUrl)
        ->assertSuccessful()
        ->assertSee('Updated Facility');

    $dish->update(['name' => 'Updated Dish']);

    $this->get($restaurantHomeUrl)
        ->assertSuccessful()
        ->assertSee('Updated Dish');
});
