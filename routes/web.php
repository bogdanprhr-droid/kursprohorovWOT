<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\TankController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HolidayOrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/tanks', 'tanks')->name('tanks');
    Route::get('/maps', 'maps')->name('maps');
    Route::get('/modes', 'modes')->name('modes');
    Route::get('/clans', 'clans')->name('clans');
    Route::get('/tech-tree', 'techTree')->name('tech-tree');
    Route::get('/news', 'news')->name('news');
    Route::get('/events', 'events')->name('events');
    Route::get('/events/winter', 'winterEvent')->name('events.winter');
});

Route::post('/events/winter/order', [HolidayOrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('events.winter.order');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:6,1');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('tanks', TankController::class)->except('show');
        Route::resource('maps', MapController::class)->except('show');
        Route::resource('events', EventController::class)->except('show');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    });
