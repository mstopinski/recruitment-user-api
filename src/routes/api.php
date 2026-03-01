<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserEmailController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}', [UserController::class, 'show'])->name('show');
    Route::patch('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    Route::post('/{user}/send-welcome-email', [UserController::class, 'sendWelcomeEmail'])->name('send-welcome-email');
    Route::post('/send-bulk-welcome-email', [UserController::class, 'sendBulkWelcomeEmail'])->name('send-bulk-welcome-email');

    Route::prefix('{user}/emails')->name('emails.')->scopeBindings()->group(function () {
        Route::get('/', [UserEmailController::class, 'index'])->name('index');
        Route::post('/', [UserEmailController::class, 'store'])->name('store');
        Route::delete('/{email}', [UserEmailController::class, 'destroy'])->name('destroy');
    });
});
