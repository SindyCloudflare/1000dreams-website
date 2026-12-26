<?php

use App\Enums\FilamentPanel;
use App\Enums\RestaurantHomeSection;
use App\Enums\Role;
use App\Filament\Restaurant\Resources\HomeSections\Pages\CreateHomeSection;
use App\Filament\Restaurant\Resources\HomeSections\Pages\EditHomeSection;
use App\Filament\Restaurant\Resources\HomeSections\Pages\ListHomeSection;
use App\Models\Restaurant\HomeSection;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => Role::Restaurant]));
    Filament::setCurrentPanel(Filament::getPanel(FilamentPanel::RestaurantPanelId->value));
});

test('restaurant home sections list, create, and edit pages render and save', function () {
    $section = HomeSection::factory()->create([
        'section' => RestaurantHomeSection::Hero,
        'image_alt' => 'Initial Hero Image',
    ]);

    Livewire::test(ListHomeSection::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$section]);

    Livewire::test(CreateHomeSection::class)
        ->assertSuccessful()
        ->fillForm([
            'section' => RestaurantHomeSection::Moments->value,
            'image_alt' => 'New Moments Image',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(HomeSection::where('image_alt', 'New Moments Image')->exists())->toBeTrue();

    Livewire::test(EditHomeSection::class, ['record' => $section->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'image_alt' => 'Updated Hero Image',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($section->fresh()->image_alt)->toBe('Updated Hero Image');
});
