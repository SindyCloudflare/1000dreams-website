<?php

namespace App\Providers\Filament;

use App\Enums\FilamentPanel;
use App\Enums\Role;
use App\Filament\Hotel\Pages\Auth\Login as HotelLogin;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Notifications\Notification;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\App;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Spatie\ResponseCache\Facades\ResponseCache;

class HotelPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id(FilamentPanel::HotelPanelId->value)
            ->brandName('1000 Dreams Hotel')
            ->domain(config('domain.hotel'))
            ->path(FilamentPanel::PagePrefix->value)
            ->login(HotelLogin::class)
            ->bootUsing(fn () => App::setLocale('id'))
            ->sidebarCollapsibleOnDesktop()
            ->userMenuItems([
                Action::make('viewSite')
                    ->label('Lihat Situs')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (): string => 'http://'.config('domain.hotel'), shouldOpenInNewTab: true),
                Action::make('switchToRestaurant')
                    ->label('Admin Restoran')
                    ->icon('heroicon-o-arrows-right-left')
                    ->url(fn (): string => 'http://'.config('domain.restaurant').'/'.FilamentPanel::PagePrefix->value)
                    ->visible(fn (): bool => auth()->user()?->role === Role::SuperAdmin),
                Action::make('purgeCache')
                    ->label('Bersihkan Cache')
                    ->icon('heroicon-o-arrow-path')
                    ->action(function (): void {
                        ResponseCache::clear();

                        Notification::make()
                            ->title('Cache halaman berhasil dibersihkan')
                            ->success()
                            ->send();
                    }),
            ])
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Hotel/Resources'), for: 'App\Filament\Hotel\Resources')
            ->discoverPages(in: app_path('Filament/Hotel/Pages'), for: 'App\Filament\Hotel\Pages')
            ->pages([])
            ->discoverWidgets(in: app_path('Filament/Hotel/Widgets'), for: 'App\Filament\Hotel\Widgets')
            ->widgets([])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
