<?php

namespace App\Filament\Restaurant\Resources\StorySlides\Pages;

use App\Filament\Restaurant\Resources\StorySlides\StorySlideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStorySlides extends ListRecords
{
    protected static string $resource = StorySlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
