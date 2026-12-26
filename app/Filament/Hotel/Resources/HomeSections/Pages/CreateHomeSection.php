<?php

namespace App\Filament\Hotel\Resources\HomeSections\Pages;

use App\Filament\Hotel\Resources\HomeSections\HomeSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHomeSection extends CreateRecord
{
    protected static string $resource = HomeSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
