<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TrackingController;
use App\Http\Middleware\ForceEnglish;
use App\Support\Locale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// The book page: English at /, Urdu at /ur. English used to be at /en; old links still work.
Route::get('/', HomeController::class)->name('home');
Route::get('/ur', HomeController::class)->name('home.ur');
Route::get('/en', fn (Request $request) => redirect()->to(Locale::home('en', $request->query()), 301));
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/thank-you', [OrderController::class, 'show'])->name('order.thanks');
Route::get('/track', [TrackingController::class, 'show'])->name('track');
Route::post('/track', [TrackingController::class, 'find'])->middleware('throttle:tracking')->name('track.find');

Route::prefix('admin')->name('admin.')->middleware(ForceEnglish::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\LoginController::class, 'show'])->name('login');
        Route::post('/login', [Admin\LoginController::class, 'store'])->middleware('throttle:admin-login');
    });

    Route::middleware(['auth', 'auth.session'])->group(function () {
        Route::redirect('/', '/admin/orders');
        Route::post('/logout', [Admin\LoginController::class, 'destroy'])->name('logout');

        Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/export', Admin\ExportController::class)->name('orders.export');
        Route::get('/orders/print', [Admin\PrintController::class, 'show'])->name('orders.print');
        Route::post('/orders/print', [Admin\PrintController::class, 'store']);
        Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/orders/{order}/courier', [Admin\OrderController::class, 'updateCourier'])->name('orders.courier');
        Route::post('/orders/{order}/notes', [Admin\OrderController::class, 'storeNote'])->name('orders.notes');

        Route::get('/settings', [Admin\SettingsController::class, 'edit'])->name('settings');
        Route::put('/settings', [Admin\SettingsController::class, 'update']);
        Route::get('/password', [Admin\PasswordController::class, 'edit'])->name('password');
        Route::put('/password', [Admin\PasswordController::class, 'update']);
    });
});

// The share picture as a page, to export again after the cover or headline changes.
if (app()->isLocal()) {
    Route::view('/share-image', 'share-image');
}
