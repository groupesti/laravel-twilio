<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Carbon;
use Twilio\Models\TwilioMessage;
use Twilio\Support\TwilioPayload;

final class HandleTwilioMessageStatusAction
{
    public function __construct(
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(array $payload): ?TwilioMessage
    {
        $sid = TwilioPayload::nullableString($payload['MessageSid'] ?? null);

        if ($sid === null) {
            $this->audit->handle('message.status_missing_sid', [
                'source' => 'twilio',
                'level' => 'warning',
                'payload' => $payload,
            ]);

            return null;
        }

        $message = TwilioMessage::where('twilio_sid', $sid)->first();

        if ($message === null) {
            $this->audit->handle('message.status_unknown_sid', [
                'source' => 'twilio',
                'level' => 'warning',
                'twilio_sid' => $sid,
                'payload' => $payload,
            ]);

            return null;
        }

        $status = TwilioPayload::nullableString($payload['MessageStatus'] ?? null)
            ?? TwilioPayload::nullableString($payload['SmsStatus'] ?? null);
        $this->ensureStatus->handle('message', $status);

        $message->update([
            'status' => $status ?? $message->status,
            'error_code' => TwilioPayload::nullableString($payload['ErrorCode'] ?? null),
            'error_message' => TwilioPayload::nullableString($payload['ErrorMessage'] ?? null),
            'price' => TwilioPayload::nullableDecimal($payload['Price'] ?? null),
            'price_unit' => TwilioPayload::nullableString($payload['PriceUnit'] ?? null),
            'delivered_at' => $status === 'delivered' ? Carbon::now() : $message->delivered_at,
            'raw_payload' => array_merge($message->raw_payload ?? [], ['status_callback' => $payload]),
        ]);

        $this->audit->handle('message.status_updated', [
            'source' => 'twilio',
            'auditable' => $message,
            'twilio_sid' => $sid,
            'status' => $status,
            'payload' => $payload,
        ]);

        return $message->refresh();
    }
}
