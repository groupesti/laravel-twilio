<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Twilio\Http\Controllers\TwilioAdminAuditController;
use Twilio\Http\Controllers\TwilioAdminCallController;
use Twilio\Http\Controllers\TwilioAdminConfigController;
use Twilio\Http\Controllers\TwilioAdminDashboardController;
use Twilio\Http\Controllers\TwilioAdminMediaController;
use Twilio\Http\Controllers\TwilioAdminMessageController;
use Twilio\Http\Controllers\TwilioAdminStatusController;

Route::prefix('admin/twilio')->name('admin.twilio.')->middleware(['web', 'auth'])->group(function (): void {

    Route::get('/', TwilioAdminDashboardController::class)->name('dashboard');

    Route::prefix('messages')->name('messages.')->group(function (): void {
        Route::get('/', [TwilioAdminMessageController::class, 'index'])->name('index');
        Route::post('/', [TwilioAdminMessageController::class, 'store'])->name('store');
    });

    Route::prefix('calls')->name('calls.')->group(function (): void {
        Route::get('/', [TwilioAdminCallController::class, 'index'])->name('index');
        Route::post('/', [TwilioAdminCallController::class, 'store'])->name('store');
    });

    Route::prefix('media')->name('media.')->group(function (): void {
        Route::get('/', [TwilioAdminMediaController::class, 'index'])->name('index');
        Route::post('/{media}/download', [TwilioAdminMediaController::class, 'download'])->name('download');
        Route::get('/{media}/file', [TwilioAdminMediaController::class, 'file'])->name('file');
    });

    Route::get('/statuses', [TwilioAdminStatusController::class, 'index'])->name('statuses.index');

    Route::prefix('config')->name('config.')->group(function (): void {
        Route::get('/', [TwilioAdminConfigController::class, 'edit'])->name('edit');
        Route::put('/', [TwilioAdminConfigController::class, 'update'])->name('update');
    });

    Route::get('/audit', TwilioAdminAuditController::class)->name('audit');
});
