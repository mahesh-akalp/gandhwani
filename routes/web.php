<?php

use App\Http\Controllers\Admin\ApplicationAdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

// Public site
Route::view('/', 'home')->name('home');
Route::post('/apply', [ApplicationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('apply.store');

// Admin panel
Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('admin.login.post');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('/', [ApplicationAdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('applications', [ApplicationAdminController::class, 'index'])->name('admin.applications.index');
        Route::get('applications/export', [ApplicationAdminController::class, 'export'])->name('admin.applications.export');
        Route::get('applications/{application}', [ApplicationAdminController::class, 'show'])->name('admin.applications.show');
        Route::delete('applications/{application}', [ApplicationAdminController::class, 'destroy'])->name('admin.applications.destroy');
    });
});
