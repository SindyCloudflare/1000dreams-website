<?php

use App\Enums\FilamentPanel;
use App\Enums\Role;
use App\Filament\Restaurant\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Restaurant\Resources\MenuItems\Pages\EditMenuItem;
use App\Filament\Restaurant\Resources\MenuItems\Pages\ListMenuItems;
use App\Filament\Restaurant\Resources\StorySlides\Pages\CreateStorySlide;
use App\Filament\Restaurant\Resources\StorySlides\Pages\EditStorySlide;
use App\Filament\Restaurant\Resources\StorySlides\Pages\ListStorySlides;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\StorySlide;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(
        Filament::getPanel(FilamentPanel::RestaurantPanelId->value)
    );
});

test('restaurant and super admin users can access restaurant resources while hotel user cannot', function () {
    $restaurantUser = User::factory()->create(['role' => Role::Restaurant]);
    $superAdmin = User::factory()->create(['role' => Role::SuperAdmin]);
    $hotelUser = User::factory()->create(['role' => Role::Hotel]);

    $this->actingAs($hotelUser)
        ->get('http://'.config('domain.restaurant').'/manage')
        ->assertForbidden();

    foreach ([$restaurantUser, $superAdmin] as $authorizedUser) {
        $this->actingAs($authorizedUser)
            ->get('http://'.config('domain.restaurant').'/manage/story-slides')
            ->assertSuccessful();

        $this->actingAs($authorizedUser)
            ->get('http://'.config('domain.restaurant').'/manage/menu-items')
            ->assertSuccessful();
    }
});

test('restaurant admin can list, create, and edit story slides with image upload', function () {
    Storage::fake('public');

    $user = User::factory()->create(['role' => Role::Restaurant]);
    $this->actingAs($user);

    $existingSlide = StorySlide::factory()->create(['caption' => 'Existing Dining View']);

    Livewire::test(ListStorySlides::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$existingSlide]);

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    $image = UploadedFile::fake()->createWithContent('story-table.png', $tinyPng);

    Livewire::test(CreateStorySlide::class)
        ->fillForm([
            'image' => $image,
            'image_alt' => 'Table set for sunset dinner',
            'caption' => 'Sunset Dining View',
            'sort_order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $createdSlide = StorySlide::query()->where('caption', 'Sunset Dining View')->first();
    expect($createdSlide)->not->toBeNull();
    expect($createdSlide->image)->not->toBeNull();
    Storage::disk('public')->assertExists($createdSlide->image);

    Livewire::test(EditStorySlide::class, ['record' => $createdSlide->getKey()])
        ->fillForm([
            'caption' => 'Sunset Dining View Updated',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($createdSlide->fresh()->caption)->toBe('Sunset Dining View Updated');
});

test('restaurant admin can list, create, and edit menu items with food variants', function () {
    Storage::fake('public');

    $user = User::factory()->create(['role' => Role::Restaurant]);
    $this->actingAs($user);

    $existingDish = MenuItem::factory()->create(['name' => 'Existing Dish']);

    Livewire::test(ListMenuItems::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$existingDish]);

    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
    $image = UploadedFile::fake()->createWithContent('satay.png', $tinyPng);

    Livewire::test(CreateMenuItem::class)
        ->fillForm([
            'category_label' => '05 / GRILL',
            'name' => 'Balinese Satay',
            'description' => 'Charcoal grilled skewers with peanut sauce.',
            'price_label' => 'IDR 75k',
            'image' => $image,
            'image_alt' => 'Balinese Satay skewers',
            'sort_order' => 5,
            'is_active' => true,
            'variants' => [
                [
                    'name' => 'Chicken',
                    'price_label' => 'IDR 75k',
                    'is_active' => true,
                ],
                [
                    'name' => 'Seafood Mix',
                    'price_label' => 'IDR 95k',
                    'is_active' => true,
                ],
            ],
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $createdDish = MenuItem::query()->where('name', 'Balinese Satay')->with('variants')->first();
    expect($createdDish)->not->toBeNull();
    expect($createdDish->image)->not->toBeNull();
    Storage::disk('public')->assertExists($createdDish->image);
    expect($createdDish->variants)->toHaveCount(2);
    expect($createdDish->variants->pluck('name')->all())->toBe(['Chicken', 'Seafood Mix']);

    Livewire::test(EditMenuItem::class, ['record' => $createdDish->getKey()])
        ->fillForm([
            'name' => 'Balinese Satay Platter',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($createdDish->fresh()->name)->toBe('Balinese Satay Platter');
});
