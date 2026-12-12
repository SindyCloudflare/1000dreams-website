<?php

// This route is for the restaurant website and
// already grouped by domain config("domain.restaurant") in web.php

use App\Http\Controllers\Restaurant\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('restaurant.home');
