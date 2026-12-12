<?php

namespace App\Filament\Restaurant\Widgets;

use App\Filament\Restaurant\Resources\MenuItems\MenuItemResource;
use App\Filament\Restaurant\Resources\StorySlides\StorySlideResource;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\MenuVariant;
use App\Models\Restaurant\StorySlide;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RestaurantStatsOverviewWidget extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $totalSlides = StorySlide::query()->count();
        $activeSlides = StorySlide::query()->active()->count();

        $totalMenuItems = MenuItem::query()->count();
        $activeMenuItems = MenuItem::query()->active()->count();

        $totalVariants = MenuVariant::query()->count();
        $activeVariants = MenuVariant::query()->active()->count();
        $itemsWithVariants = MenuItem::query()->has('variants')->count();

        return [
            Stat::make('Active Story Slides', "{$activeSlides} / {$totalSlides}")
                ->description('Auto-sliding around the table gallery')
                ->descriptionIcon(Heroicon::OutlinedPhoto)
                ->color($activeSlides > 0 ? 'info' : 'warning')
                ->url(StorySlideResource::getUrl('index')),
            Stat::make('Active Menu Items', "{$activeMenuItems} / {$totalMenuItems}")
                ->description('Published under From Our Kitchen')
                ->descriptionIcon(Heroicon::OutlinedSquares2x2)
                ->color($activeMenuItems > 0 ? 'success' : 'warning')
                ->url(MenuItemResource::getUrl('index')),
            Stat::make('Food Variants', "{$activeVariants} / {$totalVariants}")
                ->description("{$itemsWithVariants} dishes with selectable options")
                ->descriptionIcon(Heroicon::OutlinedTag)
                ->color($activeVariants > 0 ? 'primary' : 'gray')
                ->url(MenuItemResource::getUrl('index')),
        ];
    }
}
