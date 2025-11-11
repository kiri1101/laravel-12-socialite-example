<?php

use App\Http\Controllers\SocialAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::prefix('/auth')->controller(SocialAuthController::class)->group(function () {
    Route::get('redirect', 'authenticate');

    Route::get('callback', 'authCallback');
});

require __DIR__ . '/auth.php';
