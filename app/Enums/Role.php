<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Role: string implements HasColor, HasLabel
{
    case SuperAdmin = 'super_admin';
    case Hotel = 'hotel';
    case Restaurant = 'restaurant';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Hotel => 'Hotel Admin',
            self::Restaurant => 'Restaurant Admin',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::SuperAdmin => 'danger',
            self::Hotel => 'warning',
            self::Restaurant => 'success',
        };
    }
}
