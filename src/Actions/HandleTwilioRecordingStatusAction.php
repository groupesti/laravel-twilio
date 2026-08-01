<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Twilio\Models\TwilioCall;
use Twilio\Support\TwilioPayload;

final class HandleTwilioRecordingStatusAction
{
    public function __construct(
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(array $payload): ?TwilioCall
    {
        $sid = TwilioPayload::nullableString($payload['CallSid'] ?? null);

        if ($sid === null) {
            $this->audit->handle('recording.status_missing_sid', [
                'source' => 'twilio',
                'level' => 'warning',
                'payload' => $payload,
            ]);

            return null;
        }

        $call = TwilioCall::where('twilio_sid', $sid)->first();

        if ($call === null) {
            $this->audit->handle('recording.status_unknown_sid', [
                'source' => 'twilio',
                'level' => 'warning',
                'twilio_sid' => $sid,
                'payload' => $payload,
            ]);

            return null;
        }

        $call->update([
            'recording_url' => TwilioPayload::nullableString($payload['RecordingUrl'] ?? null),
            'raw_payload' => array_merge($call->raw_payload ?? [], ['recording_callback' => $payload]),
        ]);

        $this->audit->handle('recording.status_updated', [
            'source' => 'twilio',
            'auditable' => $call,
            'twilio_sid' => $sid,
            'status' => TwilioPayload::nullableString($payload['RecordingStatus'] ?? null),
            'payload' => $payload,
        ]);

        return $call->refresh();
    }
}
