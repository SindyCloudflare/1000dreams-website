<?php

// This route is for the hotel website and
// already grouped by domain config("domain.hotel") in web.php

use App\Http\Controllers\Hotel\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('hotel.home');
Route::get('/rooms', [PageController::class, 'rooms'])->name('hotel.rooms');
