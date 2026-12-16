<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// Public: Contact Us popup submits here (AJAX)
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// Admin
Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('admin.login.post');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('/', [ContactAdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('entries', [ContactAdminController::class, 'index'])->name('admin.contacts.index');
        Route::get('contacts/export', [ContactAdminController::class, 'export'])->name('admin.contacts.export');
        Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('admin.contacts.show');
        Route::delete('contacts/{contact}', [ContactAdminController::class, 'destroy'])->name('admin.contacts.destroy');
    });
});
