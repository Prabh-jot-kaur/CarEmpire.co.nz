<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminAuthController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/locations', [PageController::class, 'locations'])->name('locations');
Route::get('/sell-your-car', [PageController::class, 'sellYourCar'])->name('sell-your-car');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/features', [PageController::class, 'features'])->name('features');

// Post endpoints for forms
Route::post('/inquiry', [PageController::class, 'storeInquiry'])->name('inquiry.store');

// Admin Auth Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin view (Protected)
Route::middleware(['admin.auth'])->group(function () {
    Route::get('/admin', [PageController::class, 'admin'])->name('admin');
});
