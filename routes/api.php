<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Twilio\Http\Controllers\TwilioApiAuditController;
use Twilio\Http\Controllers\TwilioApiCallController;
use Twilio\Http\Controllers\TwilioApiConfigController;
use Twilio\Http\Controllers\TwilioApiDashboardController;
use Twilio\Http\Controllers\TwilioApiMediaController;
use Twilio\Http\Controllers\TwilioApiMessageController;
use Twilio\Http\Controllers\TwilioApiStatusController;
use Twilio\Http\Controllers\TwilioApiTotpController;

Route::prefix('twilio')->name('api.twilio.')->middleware(['auth:sanctum', 'twilio.audit'])->group(function (): void {

    Route::get('/', TwilioApiDashboardController::class)->name('dashboard');

    Route::prefix('messages')->name('messages.')->group(function (): void {
        Route::get('/', [TwilioApiMessageController::class, 'index'])->name('index');
        Route::post('/', [TwilioApiMessageController::class, 'store'])->name('store');
    });

    Route::prefix('calls')->name('calls.')->group(function (): void {
        Route::get('/', [TwilioApiCallController::class, 'index'])->name('index');
        Route::post('/', [TwilioApiCallController::class, 'store'])->name('store');
    });

    Route::prefix('media')->name('media.')->group(function (): void {
        Route::get('/', [TwilioApiMediaController::class, 'index'])->name('index');
        Route::post('/{media}/download', [TwilioApiMediaController::class, 'download'])->name('download');
    });

    Route::get('/statuses', TwilioApiStatusController::class)->name('statuses');

    Route::prefix('config')->name('config.')->group(function (): void {
        Route::get('/', [TwilioApiConfigController::class, 'show'])->name('show');
        Route::put('/', [TwilioApiConfigController::class, 'update'])->name('update');
    });

    Route::get('/audit', TwilioApiAuditController::class)->name('audit');

    Route::prefix('totp')->name('totp.')->group(function (): void {
        Route::get('/', [TwilioApiTotpController::class, 'index'])->name('index');
        Route::post('/', [TwilioApiTotpController::class, 'store'])->name('store');
        Route::post('/verify', [TwilioApiTotpController::class, 'verify'])->name('verify');
    });
});
