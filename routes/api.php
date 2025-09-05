<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeedbackController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('user')->controller(AuthController::class)->group(function () {
    Route::post('register', 'register')->name('user.register');
    Route::post('login', 'login')->name('user.login');
    Route::post('logout', 'logout')->name('user.logout')->middleware('auth:sanctum');
});

Route::resource('feedback', FeedbackController::class)->only(['index', 'store'])->middleware('auth:sanctum');
