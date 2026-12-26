<?php

// This route is for the restaurant website and
// already grouped by domain config("domain.restaurant") in web.php

use App\Http\Controllers\Restaurant\PageController;
use App\Http\Controllers\Restaurant\SeoController;
use Illuminate\Support\Facades\Route;
use Spatie\ResponseCache\Middlewares\CacheResponse;

Route::middleware(CacheResponse::class)->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('restaurant.home');
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('restaurant.sitemap');
    Route::get('/robots.txt', [SeoController::class, 'robots'])->name('restaurant.robots');
    Route::get('/llms.txt', [SeoController::class, 'llms'])->name('restaurant.llms');
});
