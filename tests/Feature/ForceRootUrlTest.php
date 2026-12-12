<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('root url, asset urls, and public storage urls match the current request host', function () {
    $hotelHost = config('domain.hotel');
    $restaurantHost = config('domain.restaurant');

    $this->get('http://'.$hotelHost.':8000/')
        ->assertOk();

    expect(url('/'))->toBe('http://'.$hotelHost.':8000')
        ->and(asset('build/app.js'))->toBe('http://'.$hotelHost.':8000/build/app.js')
        ->and(Storage::disk('public')->url('hotel/rooms/test.webp'))->toBe('http://'.$hotelHost.':8000/storage/hotel/rooms/test.webp');

    $this->get('http://'.$restaurantHost.':8000/')
        ->assertOk();

    expect(url('/'))->toBe('http://'.$restaurantHost.':8000')
        ->and(asset('build/app.js'))->toBe('http://'.$restaurantHost.':8000/build/app.js')
        ->and(Storage::disk('public')->url('restaurant/menu/test.webp'))->toBe('http://'.$restaurantHost.':8000/storage/restaurant/menu/test.webp');
});
