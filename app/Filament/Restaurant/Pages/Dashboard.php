<?php

namespace App\Filament\Restaurant\Pages;

use App\Filament\Restaurant\Widgets\MenuItemsOverviewWidget;
use App\Filament\Restaurant\Widgets\RestaurantQuickLinksWidget;
use App\Filament\Restaurant\Widgets\RestaurantStatsOverviewWidget;
use App\Filament\Restaurant\Widgets\StorySlidesOverviewWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Restaurant Dashboard';

    /**
     * @return int|array<string, ?int>
     */
    public function getColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 3,
        ];
    }

    public function getWidgets(): array
    {
        return [
            RestaurantQuickLinksWidget::class,
            RestaurantStatsOverviewWidget::class,
            MenuItemsOverviewWidget::class,
            StorySlidesOverviewWidget::class,
        ];
    }
}
