<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Hotel = 'hotel';
    case Restaurant = 'restaurant';
}
