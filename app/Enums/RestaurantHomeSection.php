<?php

namespace App\Enums;

enum RestaurantHomeSection: string
{
    case Hero = 'hero';
    case Moments = 'moments';

    public function label(): string
    {
        return match ($this) {
            self::Hero => 'Hero Image',
            self::Moments => 'Moments Gallery',
        };
    }
}
