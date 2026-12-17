<?php

use App\Http\Controllers\HomestayController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomestayController::class, 'home'])->name('home');
Route::get('/explore', [HomestayController::class, 'explore'])->name('explore');
Route::get('/destinations', [HomestayController::class, 'destinations'])->name('destinations');
Route::get('/experiences', [HomestayController::class, 'experiences'])->name('experiences');
Route::get('/how-it-works', [HomestayController::class, 'howItWorks'])->name('how-it-works');
Route::get('/become-a-host', [HomestayController::class, 'becomeAHost'])->name('become-a-host');
Route::post('/become-a-host', [HomestayController::class, 'registerProperty'])->name('become-a-host.store');
Route::get('/stays/{id}', [HomestayController::class, 'show'])->name('stays.show');
Route::get('/host/dashboard', [HomestayController::class, 'dashboard'])->name('host.dashboard');
Route::get('/admin', [HomestayController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/enquiry', [HomestayController::class, 'submitEnquiry'])->name('enquiry.store');
