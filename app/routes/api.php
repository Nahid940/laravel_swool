<?php

use App\Http\Controllers\Api\UserEventController;
use Illuminate\Support\Facades\Route;

Route::post('/events', [UserEventController::class, 'store']);