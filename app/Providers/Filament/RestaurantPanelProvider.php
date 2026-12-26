<?php

namespace App\Providers\Filament;

use App\Enums\FilamentPanel;
use App\Enums\Role;
use App\Filament\Restaurant\Pages\Auth\Login as RestaurantLogin;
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

class RestaurantPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id(FilamentPanel::RestaurantPanelId->value)
            ->domain(config('domain.restaurant'))
            ->path(FilamentPanel::PagePrefix->value)
            ->login(RestaurantLogin::class)
            ->brandName('1000 Dreams Restaurant')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->bootUsing(fn () => App::setLocale('id'))
            ->sidebarCollapsibleOnDesktop()
            ->userMenuItems([
                Action::make('viewSite')
                    ->label('Lihat Situs')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (): string => 'http://'.config('domain.restaurant'), shouldOpenInNewTab: true),
                Action::make('switchToHotel')
                    ->label('Admin Hotel')
                    ->icon('heroicon-o-arrows-right-left')
                    ->url(fn (): string => 'http://'.config('domain.hotel').'/'.FilamentPanel::PagePrefix->value)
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
            ->discoverResources(in: app_path('Filament/Restaurant/Resources'), for: 'App\Filament\Restaurant\Resources')
            ->discoverPages(in: app_path('Filament/Restaurant/Pages'), for: 'App\Filament\Restaurant\Pages')
            ->pages([])
            ->discoverWidgets(in: app_path('Filament/Restaurant/Widgets'), for: 'App\Filament\Restaurant\Widgets')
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
