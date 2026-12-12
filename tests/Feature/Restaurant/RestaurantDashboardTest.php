<?php

use App\Enums\FilamentPanel;
use App\Enums\Role;
use App\Filament\Restaurant\Pages\Dashboard;
use App\Filament\Restaurant\Widgets\MenuItemsOverviewWidget;
use App\Filament\Restaurant\Widgets\RestaurantQuickLinksWidget;
use App\Filament\Restaurant\Widgets\RestaurantStatsOverviewWidget;
use App\Filament\Restaurant\Widgets\StorySlidesOverviewWidget;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\MenuVariant;
use App\Models\Restaurant\StorySlide;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(
        Filament::getPanel(FilamentPanel::RestaurantPanelId->value)
    );
});

test('restaurant dashboard renders custom branding and widgets without filament info widget', function () {
    $restaurantUser = User::factory()->create(['role' => Role::Restaurant]);

    StorySlide::factory()->create(['caption' => 'Evening Lanterns', 'is_active' => true, 'sort_order' => 1]);
    StorySlide::factory()->create(['caption' => 'Draft Slide', 'is_active' => false, 'sort_order' => 2]);

    $menuItem = MenuItem::factory()->create(['name' => 'Pepes Ikan', 'is_active' => true, 'sort_order' => 1]);
    MenuItem::factory()->create(['name' => 'Draft Dish', 'is_active' => false, 'sort_order' => 2]);
    MenuVariant::factory()->for($menuItem, 'menuItem')->create(['name' => 'Single', 'is_active' => true]);

    $this->actingAs($restaurantUser)
        ->get('http://'.config('domain.restaurant').'/manage')
        ->assertSuccessful()
        ->assertSee('1000 Dreams Restaurant')
        ->assertSee('Restaurant Dashboard')
        ->assertSee('1000 Dreams Restaurant Workspace')
        ->assertSee('Active Story Slides')
        ->assertSee('Active Menu Items')
        ->assertSee('Food Variants')
        ->assertSee('1 / 2')
        ->assertDontSee('Welcome')
        ->assertDontSee('filamentphp.com');

    Livewire::actingAs($restaurantUser)
        ->test(Dashboard::class)
        ->assertOk();

    Livewire::actingAs($restaurantUser)
        ->test(RestaurantQuickLinksWidget::class)
        ->assertOk()
        ->assertSee(route('restaurant.home'))
        ->assertSee(route('restaurant.home').'#menu');

    Livewire::actingAs($restaurantUser)
        ->test(RestaurantStatsOverviewWidget::class)
        ->assertOk()
        ->assertSee('1 / 2')
        ->assertSee('1 / 1');
});

test('restaurant dashboard overview table widgets display ordered menu items and story slides', function () {
    $restaurantUser = User::factory()->create(['role' => Role::Restaurant]);

    $secondDish = MenuItem::factory()->create(['name' => 'Second Dish', 'sort_order' => 2]);
    $firstDish = MenuItem::factory()->create(['name' => 'First Dish', 'sort_order' => 1]);

    $secondSlide = StorySlide::factory()->create(['caption' => 'Second Slide', 'sort_order' => 2]);
    $firstSlide = StorySlide::factory()->create(['caption' => 'First Slide', 'sort_order' => 1]);

    Livewire::actingAs($restaurantUser)
        ->test(MenuItemsOverviewWidget::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$firstDish, $secondDish], inOrder: true);

    Livewire::actingAs($restaurantUser)
        ->test(StorySlidesOverviewWidget::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$firstSlide, $secondSlide], inOrder: true);
});
