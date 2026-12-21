<?php

use App\Models\Hotel\Room;
use App\Models\Restaurant\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('hotel domain serves independent sitemap, robots.txt, and llms.txt', function () {
    $hotelHost = config('domain.hotel');
    $restaurantHost = config('domain.restaurant');

    Room::factory()->create(['name' => 'Garden Bungalow', 'is_active' => true]);

    $this->get('http://'.$hotelHost.'/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('http://'.$hotelHost)
        ->assertSee('http://'.$hotelHost.'/rooms')
        ->assertDontSee($restaurantHost);

    $this->get('http://'.$hotelHost.'/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /manage')
        ->assertSee('Sitemap: http://'.$hotelHost.'/sitemap.xml');

    $this->get('http://'.$hotelHost.'/llms.txt')
        ->assertOk()
        ->assertSee('# 1000 Dream Bungalow')
        ->assertSee('Garden Bungalow');
});

test('restaurant domain serves independent sitemap, robots.txt, and llms.txt', function () {
    $hotelHost = config('domain.hotel');
    $restaurantHost = config('domain.restaurant');

    MenuItem::factory()->create(['name' => 'Nasi Goreng Lovina', 'is_active' => true]);

    $this->get('http://'.$restaurantHost.'/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('http://'.$restaurantHost)
        ->assertDontSee($hotelHost);

    $this->get('http://'.$restaurantHost.'/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /manage')
        ->assertSee('Sitemap: http://'.$restaurantHost.'/sitemap.xml');

    $this->get('http://'.$restaurantHost.'/llms.txt')
        ->assertOk()
        ->assertSee('# 1000 Dream Restaurant')
        ->assertSee('Nasi Goreng Lovina');
});

test('hotel and restaurant pages render canonical, open graph, and json-ld structured data', function () {
    $hotelHost = config('domain.hotel');
    $restaurantHost = config('domain.restaurant');

    $this->get('http://'.$hotelHost.'/')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="http://'.$hotelHost.'"/>', false)
        ->assertSee('<meta property="og:title"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"Hotel"', false);

    $this->get('http://'.$hotelHost.'/rooms')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="http://'.$hotelHost.'/rooms"/>', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"ItemList"', false);

    $this->get('http://'.$restaurantHost.'/')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="http://'.$restaurantHost.'">', false)
        ->assertSee('<meta property="og:title"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"Restaurant"', false);
});
