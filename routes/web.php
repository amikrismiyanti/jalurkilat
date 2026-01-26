<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\DestinasiController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\KontakController;

use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login']);

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN AREA (WAJIB LOGIN + ROLE ADMIN)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', AdminMiddleware::class]) // ✅ INI KUNCI UTAMA
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('event', EventController::class);
        Route::resource('destinasi', DestinasiController::class);
        Route::resource('artikel', ArtikelController::class);

        Route::get('/kontak', [KontakController::class, 'index'])
            ->name('kontak.index');

        Route::delete('/kontak/{id}', [KontakController::class, 'destroy'])
            ->name('kontak.destroy');
});

/*
|--------------------------------------------------------------------------
| FRONTEND (USER / PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'home'])
    ->name('home');

Route::get('/event', [FrontendController::class, 'event'])
    ->name('event');

Route::get('/event/{id}', [FrontendController::class, 'eventDetail'])
    ->name('event.detail');

Route::get('/destinasi', [FrontendController::class, 'destinasi'])
    ->name('destinasi');

Route::get('/destinasi/{id}', [FrontendController::class, 'destinasiDetail'])
    ->name('destinasi.detail');

Route::get('/artikel', [FrontendController::class, 'artikel'])
    ->name('artikel');

Route::get('/artikel/{id}', [FrontendController::class, 'artikelDetail'])
    ->name('artikel.detail');

Route::get('/tentang', [FrontendController::class, 'tentang'])
    ->name('tentang');

Route::get('/kontak', [FrontendController::class, 'kontak'])
    ->name('kontak');

Route::post('/kontak', [FrontendController::class, 'kontakStore'])
    ->name('kontak.store');
