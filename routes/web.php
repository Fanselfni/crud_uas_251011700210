
<?php

use App\Http\Controllers\ParkirController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::view('/', 'page.home')->name('home');

// Halaman parkir
Route::get('/parkir', [ParkirController::class, 'index'])->name('parkir.index');

// Detail parkir
Route::get('/parkir/{parkir}', [ParkirController::class, 'show'])->name('parkir.show');

// Halaman About
Route::view('/about', 'page.about')->name('about');

// Halaman Contact
Route::view('/contact', 'page.contact')->name('contact');
