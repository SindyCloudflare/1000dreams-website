<?php

namespace App\Filament\Restaurant\Widgets;

use App\Filament\Restaurant\Resources\MenuItems\MenuItemResource;
use App\Filament\Restaurant\Resources\StorySlides\StorySlideResource;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\MenuVariant;
use App\Models\Restaurant\StorySlide;
use Filament\Widgets\Widget;

class RestaurantQuickLinksWidget extends Widget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    /**
     * @var view-string
     */
    protected string $view = 'filament.restaurant.widgets.restaurant-quick-links-widget';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $homeUrl = route('restaurant.home');

        return [
            'homeUrl' => $homeUrl,
            'menuSectionUrl' => $homeUrl.'#menu',
            'createMenuItemUrl' => MenuItemResource::getUrl('create'),
            'createStorySlideUrl' => StorySlideResource::getUrl('create'),
            'activeMenuItems' => MenuItem::query()->active()->count(),
            'activeStorySlides' => StorySlide::query()->active()->count(),
            'activeVariants' => MenuVariant::query()->active()->count(),
        ];
    }
}
