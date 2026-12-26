<?php

namespace App\Filament\Restaurant\Resources\HomeSections\Pages;

use App\Enums\RestaurantHomeSection;
use App\Filament\Restaurant\Resources\HomeSections\HomeSectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListHomeSection extends ListRecords
{
    protected static string $resource = HomeSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [
            'all' => Tab::make('Semua'),
        ];

        foreach (RestaurantHomeSection::cases() as $section) {
            $tabs[$section->value] = Tab::make($section->label())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('section', $section->value));
        }

        return $tabs;
    }
}
