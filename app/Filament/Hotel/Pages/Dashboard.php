<?php

namespace App\Filament\Hotel\Pages;

use App\Filament\Hotel\Widgets\GalleryOverviewWidget;
use App\Filament\Hotel\Widgets\HotelQuickLinksWidget;
use App\Filament\Hotel\Widgets\HotelStatsOverviewWidget;
use App\Filament\Hotel\Widgets\RoomsOverviewWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Hotel Dashboard';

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
            HotelQuickLinksWidget::class,
            HotelStatsOverviewWidget::class,
            RoomsOverviewWidget::class,
            GalleryOverviewWidget::class,
        ];
    }
}
