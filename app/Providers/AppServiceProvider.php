<?php

namespace App\Providers;

use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\HomeSection as HotelHomeSection;
use App\Models\Hotel\Room;
use App\Models\Hotel\RoomFacility;
use App\Models\Restaurant\HomeSection as RestaurantHomeSection;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\MenuVariant;
use App\Models\Restaurant\StorySlide;
use App\Observers\ResponseCacheInvalidationObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force https in production
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        foreach ([
            Contact::class,
            GalleryItem::class,
            HotelHomeSection::class,
            Room::class,
            RoomFacility::class,
            RestaurantHomeSection::class,
            MenuItem::class,
            MenuVariant::class,
            StorySlide::class,
        ] as $model) {
            $model::observe(ResponseCacheInvalidationObserver::class);
        }
    }
}
