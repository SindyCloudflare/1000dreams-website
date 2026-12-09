<?php
// This route is for the hotel website and
// already grouped by domain config("domain.hotel") in web.php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hotel Website';
});