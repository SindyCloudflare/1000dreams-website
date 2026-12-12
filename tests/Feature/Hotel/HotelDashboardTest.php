<?php

use App\Enums\FilamentPanel;
use App\Enums\Role;
use App\Filament\Hotel\Pages\Dashboard;
use App\Filament\Hotel\Resources\Users\Pages\CreateUser;
use App\Filament\Hotel\Resources\Users\Pages\EditUser;
use App\Filament\Hotel\Resources\Users\Pages\ListUsers;
use App\Filament\Hotel\Resources\Users\UserResource;
use App\Filament\Hotel\Widgets\GalleryOverviewWidget;
use App\Filament\Hotel\Widgets\HotelQuickLinksWidget;
use App\Filament\Hotel\Widgets\HotelStatsOverviewWidget;
use App\Filament\Hotel\Widgets\RoomsOverviewWidget;
use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\Room;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(
        Filament::getPanel(FilamentPanel::HotelPanelId->value)
    );
});

test('hotel dashboard renders custom branding and widgets without filament info widget', function () {
    $hotelUser = User::factory()->create(['role' => Role::Hotel]);

    Room::factory()->create(['name' => 'Garden Bungalow', 'is_active' => true, 'sort_order' => 1]);
    Room::factory()->create(['name' => 'Draft Bungalow', 'is_active' => false, 'sort_order' => 2]);
    GalleryItem::factory()->create(['title' => 'Poolside Morning', 'is_featured' => true, 'is_active' => true]);
    Contact::factory()->create(['whatsapp_number' => '6281234567890']);

    $this->actingAs($hotelUser)
        ->get('http://'.config('domain.hotel').'/manage')
        ->assertSuccessful()
        ->assertSee('1000 Dreams Hotel')
        ->assertSee('Hotel Dashboard')
        ->assertSee('1000 Dreams Hotel Workspace')
        ->assertSee('Active Rooms')
        ->assertSee('1 / 2')
        ->assertDontSee('Welcome')
        ->assertDontSee('Admin Accounts')
        ->assertDontSee('filamentphp.com');

    Livewire::actingAs($hotelUser)
        ->test(Dashboard::class)
        ->assertOk();

    Livewire::actingAs($hotelUser)
        ->test(HotelQuickLinksWidget::class)
        ->assertOk()
        ->assertSee(route('hotel.home'))
        ->assertSee(route('hotel.rooms'))
        ->assertSee('+6281234567890');

    Livewire::actingAs($hotelUser)
        ->test(HotelStatsOverviewWidget::class)
        ->assertOk()
        ->assertSee('1 / 2')
        ->assertSee('1 / 1')
        ->assertSee('Active')
        ->assertDontSee('Admin Accounts');
});

test('dashboard overview table widgets display ordered rooms and gallery items', function () {
    $hotelUser = User::factory()->create(['role' => Role::Hotel]);

    $secondRoom = Room::factory()->create(['name' => 'Second Room', 'sort_order' => 2]);
    $firstRoom = Room::factory()->create(['name' => 'First Room', 'sort_order' => 1]);

    $moment = GalleryItem::factory()->create(['title' => 'Morning Walk', 'sort_order' => 1]);

    Livewire::actingAs($hotelUser)
        ->test(RoomsOverviewWidget::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$firstRoom, $secondRoom], inOrder: true);

    Livewire::actingAs($hotelUser)
        ->test(GalleryOverviewWidget::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$moment]);
});

test('super admin sees admin accounts stat and can manage users while hotel admin cannot', function () {
    $superAdmin = User::factory()->create(['role' => Role::SuperAdmin]);
    $hotelUser = User::factory()->create(['role' => Role::Hotel]);
    $restaurantUser = User::factory()->create(['role' => Role::Restaurant]);

    $this->actingAs($hotelUser)
        ->get('http://'.config('domain.hotel').'/manage/users')
        ->assertForbidden();

    $this->actingAs($superAdmin);
    expect(UserResource::canAccess())->toBeTrue()
        ->and(UserResource::canDelete($superAdmin))->toBeFalse()
        ->and(UserResource::canDelete($hotelUser))->toBeTrue();

    $this->actingAs($superAdmin)
        ->get('http://'.config('domain.hotel').'/manage')
        ->assertSuccessful()
        ->assertSee('Admin Accounts');

    $this->actingAs($superAdmin)
        ->get('http://'.config('domain.hotel').'/manage/users')
        ->assertSuccessful();

    Livewire::actingAs($superAdmin)
        ->test(ListUsers::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$superAdmin, $hotelUser, $restaurantUser]);

    Livewire::actingAs($superAdmin)
        ->test(CreateUser::class)
        ->fillForm([
            'name' => 'New Hotel Staff',
            'email' => 'staff@1000dreams.local',
            'role' => Role::Hotel->value,
            'password' => 'secret-pass-123',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $createdUser = User::query()->where('email', 'staff@1000dreams.local')->first();
    expect($createdUser)->not->toBeNull()
        ->and($createdUser->role)->toBe(Role::Hotel)
        ->and(Hash::check('secret-pass-123', $createdUser->password))->toBeTrue();

    Livewire::actingAs($superAdmin)
        ->test(EditUser::class, ['record' => $createdUser->getKey()])
        ->fillForm([
            'name' => 'Updated Hotel Staff',
            'role' => Role::Restaurant->value,
            'password' => '',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $freshUser = $createdUser->fresh();
    expect($freshUser->name)->toBe('Updated Hotel Staff')
        ->and($freshUser->role)->toBe(Role::Restaurant)
        ->and(Hash::check('secret-pass-123', $freshUser->password))->toBeTrue();
});
