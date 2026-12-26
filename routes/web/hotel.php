<?php

// This route is for the hotel website and
// already grouped by domain config("domain.hotel") in web.php

use App\Http\Controllers\Hotel\PageController;
use App\Http\Controllers\Hotel\SeoController;
use Illuminate\Support\Facades\Route;
use Spatie\ResponseCache\Middlewares\CacheResponse;

Route::middleware(CacheResponse::class)->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('hotel.home');
    Route::get('/rooms', [PageController::class, 'rooms'])->name('hotel.rooms');
    Route::get('/room/{room}', [PageController::class, 'room'])->name('hotel.room');
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('hotel.sitemap');
    Route::get('/robots.txt', [SeoController::class, 'robots'])->name('hotel.robots');
    Route::get('/llms.txt', [SeoController::class, 'llms'])->name('hotel.llms');
});
