<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/inventory', [SiteController::class, 'inventory'])->name('inventory');
Route::get('/inventory/{vehicle:slug}', [SiteController::class, 'vehicle'])->name('vehicle');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'storeInquiry'])->name('contact.store');
