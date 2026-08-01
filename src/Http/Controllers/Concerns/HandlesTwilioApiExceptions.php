<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;
use Twilio\Actions\AuditTwilioEventAction;
use Twilio\Exceptions\TwilioModuleException;

trait HandlesTwilioApiExceptions
{
    /**
     * @param  callable(): mixed  $callback
     */
    private function respondWithTwilioHandling(callable $callback): JsonResponse
    {
        try {
            $result = $callback();

            return $result instanceof JsonResponse ? $result : response()->json($result);
        } catch (TwilioModuleException $exception) {
            app(AuditTwilioEventAction::class)->handle('api.twilio_exception', [
                'source' => 'ajax',
                'level' => 'warning',
                'exception' => $exception,
                'response' => [
                    'translation_key' => $exception->translationKey(),
                    'http_status' => $exception->httpStatus(),
                ],
            ]);

            Log::warning('Twilio module exception.', [
                'message' => $exception->getMessage(),
                'translation_key' => $exception->translationKey(),
            ]);

            return response()->json([
                'message' => __($exception->translationKey()),
            ], $exception->httpStatus());
        } catch (Throwable $exception) {
            app(AuditTwilioEventAction::class)->handle('api.unexpected_exception', [
                'source' => 'ajax',
                'exception' => $exception,
            ]);

            Log::error('Unexpected Twilio module exception.', [
                'message' => $exception->getMessage(),
                'exception' => $exception::class,
            ]);

            return response()->json([
                'message' => __('twilio.errors.unexpected'),
            ], 500);
        }
    }
}
