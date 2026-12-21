<?php

namespace App\Filament\Restaurant\Resources\StorySlides\Pages;

use App\Filament\Restaurant\Resources\StorySlides\StorySlideResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStorySlide extends EditRecord
{
    protected static string $resource = StorySlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
