<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\CourierTrackingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\BranchController as AdminBranchController;
use App\Http\Controllers\Admin\ManagerController as AdminManagerController;
use App\Http\Controllers\Manager\PackageController as ManagerPackageController;

Route::get('/', function () {
    return view('login-selector');
})->name('login.selector');

Route::get('/track', function (\Illuminate\Http\Request $request) {
    if ($request->filled('code')) {
        $code = $request->query('code');
        abort_unless(is_string($code) && preg_match('/\\A[A-Za-z0-9]{6,32}\\z/', $code) === 1, 404);
        return redirect()->route('track.package', ['code' => $code]);
    }
    return view('tracking.lookup');
})->name('track.form');
Route::get('/track/{code}', function (string $code) {
    return view('tracking.show', compact('code'));
})->where('code', '[A-Za-z0-9]{6,32}')->middleware('throttle:30,1')->name('track.package');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')->name('custom.login');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('branches', AdminBranchController::class)->except(['show']);
    Route::resource('managers', AdminManagerController::class)->except(['show']);
    Route::view('/analytics', 'admin.analytics')->name('analytics');
});

// Legacy courier screens remain admin-only until the new package workflow replaces them.
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('couriers', CourierController::class);
});

/*
|--------------------------------------------------------------------------
| Branch manager package operations
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('packages/{package}/label', [ManagerPackageController::class, 'label'])->name('packages.label');
    Route::get('packages/{package}/qr', [ManagerPackageController::class, 'downloadQr'])->name('packages.qr');
    Route::resource('packages', ManagerPackageController::class);
});
