<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\CourierTrackingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AgentController;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('login-selector');
})->name('login.selector');

Route::get('/track', [CourierTrackingController::class, 'showForm'])->name('track.form');
Route::post('/track', [CourierTrackingController::class, 'lookup'])
    ->middleware('throttle:10,1')
    ->name('track.lookup');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('custom.login');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| Administrator management
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('branches', AdminBranchController::class)->except(['show']);
    Route::resource('managers', AdminManagerController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| Legacy courier screens, restricted until replaced by package workflows
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('couriers', CourierController::class);
});

