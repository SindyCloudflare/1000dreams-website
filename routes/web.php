<?php

Route::domain(config('domain.hotel'))->group(function () {
    require __DIR__.'/web/hotel.php';
});

Route::domain(config('domain.restaurant'))->group(function () {
    require __DIR__.'/web/restaurant.php';
});
