<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->controller(AuthController::class)->group(function () {
    Route::post('register', 'register')->name('user.register');
    Route::post('login', 'login')->name('user.login');
    Route::post('logout', 'logout')->name('user.logout')->middleware('auth:sanctum');
});

Route::apiResource('feedback', FeedbackController::class)->only(['index', 'show', 'store'])->middleware('auth:sanctum');

Route::apiResource('feedback.comments', CommentController::class)->only(['index', 'store'])->middleware('auth:sanctum');

Route::get('categories', [CategoryController::class, 'index'])->middleware('auth:sanctum');
