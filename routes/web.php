<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/thank-you', [OrderController::class, 'show'])->name('order.thanks');
Route::get('/track', [TrackingController::class, 'show'])->name('track');
Route::post('/track', [TrackingController::class, 'find'])->middleware('throttle:tracking')->name('track.find');
