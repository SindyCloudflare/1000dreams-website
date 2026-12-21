<?php

namespace App\Filament\Hotel\Resources\Users\Pages;

use App\Filament\Hotel\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
