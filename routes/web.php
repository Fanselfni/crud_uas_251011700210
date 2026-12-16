<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ParkirController as AdminParkirController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\ParkirController;
use Illuminate\Support\Facades\Route;


Route::view('/', 'page.home')->name('home');
Route::get('/parkir', [ParkirController::class, 'index'])->name('parkir.index');
Route::get('/parkir/{parkir}', [ParkirController::class, 'show'])->name('parkir.show');
Route::view('/about', 'page.about')->name('about');
Route::view('/contact', 'page.contact')->name('contact');


Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');


Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/parkir/pdf', [AdminParkirController::class, 'cetakPdf'])->name('parkir.pdf');

    Route::resource('parkir', AdminParkirController::class)->except('show');
});
