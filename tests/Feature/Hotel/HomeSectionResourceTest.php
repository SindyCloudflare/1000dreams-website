<?php

use App\Enums\HotelHomeSection;
use App\Enums\Role;
use App\Filament\Hotel\Resources\HomeSections\Pages\CreateHomeSection;
use App\Filament\Hotel\Resources\HomeSections\Pages\EditHomeSection;
use App\Filament\Hotel\Resources\HomeSections\Pages\ListHomeSection;
use App\Models\Hotel\HomeSection;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => Role::Hotel]));
    Filament::setCurrentPanel(Filament::getPanel('hotel'));
});

test('hotel home sections list, create, and edit pages render and save', function () {
    $section = HomeSection::factory()->create([
        'section' => HotelHomeSection::Hero,
        'image_alt' => 'Initial Hero Image',
    ]);

    Livewire::test(ListHomeSection::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$section]);

    Livewire::test(CreateHomeSection::class)
        ->assertSuccessful()
        ->fillForm([
            'section' => HotelHomeSection::Offer->value,
            'image_alt' => 'New Offer Image',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(HomeSection::where('image_alt', 'New Offer Image')->exists())->toBeTrue();

    Livewire::test(EditHomeSection::class, ['record' => $section->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'image_alt' => 'Updated Hero Image',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($section->fresh()->image_alt)->toBe('Updated Hero Image');
});
