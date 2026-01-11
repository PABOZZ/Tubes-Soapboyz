<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes - Soapboyz Laundry Shoes
|--------------------------------------------------------------------------
| Author: Dzaky Mushaddaq
*/

// Halaman Utama
Route::get('/', [PageController::class, 'index'])->name('home');

// Halaman Tentang Kami
Route::get('/about', [PageController::class, 'about'])->name('about');

// Halaman Layanan
Route::get('/services', [PageController::class, 'services'])->name('services');

// Halaman Kontak
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Submit Order dari Form Kontak
Route::post('/order', [PageController::class, 'submitOrder'])->name('order.submit');

// Halaman Testimoni
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');

// Halaman Tracking Order
Route::get('/tracking', [PageController::class, 'tracking'])->name('tracking');
