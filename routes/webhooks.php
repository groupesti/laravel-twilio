<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Twilio\Http\Controllers\TwilioMessagingWebhookController;
use Twilio\Http\Controllers\TwilioVoiceWebhookController;

// ═══════════════════════════════════════════════════════════
// Messaging webhooks (SMS)
// ═══════════════════════════════════════════════════════════

Route::prefix('messaging')->name('messaging.')->group(function (): void {
    Route::post('/inbound', [TwilioMessagingWebhookController::class, 'inbound'])->name('inbound');
    Route::post('/status', [TwilioMessagingWebhookController::class, 'status'])->name('status');
});

// ═══════════════════════════════════════════════════════════
// Voice webhooks
// ═══════════════════════════════════════════════════════════

Route::prefix('voice')->name('voice.')->group(function (): void {
    Route::post('/inbound', [TwilioVoiceWebhookController::class, 'inbound'])->name('inbound');
    Route::post('/status', [TwilioVoiceWebhookController::class, 'status'])->name('status');
    Route::post('/recording', [TwilioVoiceWebhookController::class, 'recording'])->name('recording');
});
