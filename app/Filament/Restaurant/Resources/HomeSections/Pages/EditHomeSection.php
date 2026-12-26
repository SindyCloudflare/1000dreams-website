<?php

namespace App\Filament\Restaurant\Resources\HomeSections\Pages;

use App\Filament\Restaurant\Resources\HomeSections\HomeSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditHomeSection extends EditRecord
{
    protected static string $resource = HomeSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
