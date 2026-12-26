<?php

namespace App\Observers;

use Spatie\ResponseCache\Facades\ResponseCache;

class ResponseCacheInvalidationObserver
{
    public function saved(): void
    {
        ResponseCache::clear();
    }

    public function deleted(): void
    {
        ResponseCache::clear();
    }
}
