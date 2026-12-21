<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the hotel homepage renders on the hotel domain', function () {
    $response = $this->get('http://'.config('domain.hotel').'/');

    $response->assertSuccessful();
    $response->assertViewIs('hotel.home');
    $response->assertSee('1000 Dream Bungalow');
});

test('the hotel rooms page renders on the hotel domain without restaurant link', function () {
    $response = $this->get('http://'.config('domain.hotel').'/rooms');

    $response->assertSuccessful();
    $response->assertViewIs('hotel.rooms');
    $response->assertSee('Our Rooms');
    $response->assertDontSee('Dining');
});

test('the restaurant homepage renders on the restaurant domain', function () {
    $response = $this->get('http://'.config('domain.restaurant').'/');

    $response->assertSuccessful();
    $response->assertViewIs('restaurant.home');
    $response->assertSee('DREAM RESTAURANT');
});

test('hotel routes are not accessible on the restaurant domain', function () {
    $response = $this->get('http://'.config('domain.restaurant').'/rooms');

    $response->assertNotFound();
});

test('requests without a matching domain return not found', function () {
    $response = $this->get('http://localhost/');

    $response->assertNotFound();
});
