<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;
use Twilio\Models\TwilioAudit;

final class AuditTwilioEventAction
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function handle(string $event, array $context = []): ?TwilioAudit
    {
        try {
            return DB::transaction(function () use ($event, $context): TwilioAudit {
                $auditable = $context['auditable'] ?? null;
                $exception = $context['exception'] ?? null;

                $audit = TwilioAudit::create([
                    'event' => $event,
                    'level' => $context['level'] ?? ($exception instanceof Throwable ? 'error' : 'info'),
                    'source' => $context['source'] ?? 'application',
                    'auditable_type' => $auditable instanceof Model ? $auditable::class : ($context['auditable_type'] ?? null),
                    'auditable_id' => $auditable instanceof Model ? $auditable->getKey() : ($context['auditable_id'] ?? null),
                    'twilio_sid' => $context['twilio_sid'] ?? null,
                    'status' => $context['status'] ?? null,
                    'request_method' => $context['request_method'] ?? null,
                    'request_path' => $context['request_path'] ?? null,
                    'ip_address' => $context['ip_address'] ?? null,
                    'payload' => $this->redact($context['payload'] ?? null),
                    'response' => $this->redact($context['response'] ?? null),
                    'exception_class' => $exception instanceof Throwable ? $exception::class : ($context['exception_class'] ?? null),
                    'exception_message' => $exception instanceof Throwable ? $exception->getMessage() : ($context['exception_message'] ?? null),
                ]);

                if (! $audit->exists) {
                    throw ValidationException::withMessages([
                        'audit' => __('Unable to create new Twilio audit.'),
                    ]);
                }

                return $audit->refresh();
            });
        } catch (ValidationException $exception) {
            Log::warning('Twilio audit write failed.', [
                'event' => $event,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Redacts sensitive keys from an array payload before persistence.
     */
    private function redact(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        $redacted = [];

        foreach ($value as $key => $item) {
            $normalizedKey = strtolower((string) $key);

            $redacted[$key] = str_contains($normalizedKey, 'token')
                || str_contains($normalizedKey, 'secret')
                || str_contains($normalizedKey, 'password')
                || str_contains($normalizedKey, 'code')
                ? '[redacted]'
                : $this->redact($item);
        }

        return $redacted;
    }
}
