<?php
// This route is for the restaurant website and
// already grouped by domain config("domain.restaurant") in web.php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Restaurant Website';
});