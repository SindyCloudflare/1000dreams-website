<?php

use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\MenuVariant;
use App\Models\Restaurant\StorySlide;
use Database\Seeders\RestaurantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('restaurant seeder populates story slides and menu items with variants on public page', function () {
    $this->seed(RestaurantSeeder::class);

    $response = $this->get('http://'.config('domain.restaurant').'/');

    $response->assertSuccessful()
        ->assertSee('A warm welcome, served daily.')
        ->assertSee('Fresh plates prepared to share.')
        ->assertSee('Unhurried evenings in Lovina.')
        ->assertSee('Grilled Catch of the Day')
        ->assertSee('Whole Grilled')
        ->assertSee('Fillet Portion')
        ->assertSee('Garden Fresh Bowl')
        ->assertSee('Plant-Based')
        ->assertSee('With Grilled Chicken');
});

test('public restaurant page renders static defaults when database has no story slides or menu items', function () {
    $response = $this->get('http://'.config('domain.restaurant').'/');

    $response->assertSuccessful()
        ->assertSee('A warm welcome, served daily.')
        ->assertSee('Grilled Catch of the Day')
        ->assertSee('Chocolate Delight');
});

test('public restaurant page respects active flags, sort order, local storage images, and active food variants', function () {
    StorySlide::factory()->create([
        'caption' => 'Second Slide',
        'image' => 'restaurant/story/second.jpg',
        'sort_order' => 2,
        'is_active' => true,
    ]);
    StorySlide::factory()->create([
        'caption' => 'First Slide',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    StorySlide::factory()->create([
        'caption' => 'Hidden Slide',
        'sort_order' => 3,
        'is_active' => false,
    ]);

    $secondDish = MenuItem::factory()->create([
        'category_label' => '02 / SPECIAL',
        'name' => 'Balinese Curry',
        'price_label' => 'IDR 95k',
        'image' => 'restaurant/menu/curry.jpg',
        'sort_order' => 2,
        'is_active' => true,
    ]);
    $firstDish = MenuItem::factory()->create([
        'category_label' => '01 / STARTER',
        'name' => 'Crispy Calamari',
        'price_label' => 'IDR 65k',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    MenuItem::factory()->create([
        'name' => 'Secret Draft Dish',
        'is_active' => false,
    ]);

    MenuVariant::factory()->create([
        'menu_item_id' => $firstDish->id,
        'name' => 'Regular Portion',
        'price_label' => 'IDR 65k',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    MenuVariant::factory()->create([
        'menu_item_id' => $firstDish->id,
        'name' => 'Sharing Plate',
        'price_label' => 'IDR 110k',
        'sort_order' => 2,
        'is_active' => true,
    ]);
    MenuVariant::factory()->create([
        'menu_item_id' => $firstDish->id,
        'name' => 'Disabled Variant',
        'is_active' => false,
    ]);

    $response = $this->get('http://'.config('domain.restaurant').'/');

    $response->assertSuccessful()
        ->assertSeeInOrder(['First Slide', 'Second Slide'])
        ->assertDontSee('Hidden Slide')
        ->assertSee(Storage::disk('public')->url('restaurant/story/second.jpg'))
        ->assertSee('data-story-slider', false)
        ->assertSee('data-autoplay-interval="4800"', false)
        ->assertSeeInOrder(['Crispy Calamari', 'Balinese Curry'])
        ->assertDontSee('Secret Draft Dish')
        ->assertSee(Storage::disk('public')->url('restaurant/menu/curry.jpg'))
        ->assertSee('Regular Portion')
        ->assertSee('Sharing Plate')
        ->assertSee('data-variant-price="IDR 110k"', false)
        ->assertDontSee('Disabled Variant');
});
