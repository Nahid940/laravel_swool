<?php

use Illuminate\Support\Facades\Route;
use Laravel\Octane\Facades\Octane;

static $count = 0;

Route::get('/', function () {
    // $count++;
    //return "Request number: " . $count;

    // phpinfo();

    // [$users, $orders, $revenue] = Octane::concurrently([
    //     fn() => 100,
    //     fn() => 10000,
    //     fn() => 2000,
    // ]);

    // return [$users, $orders, $revenue];
});
