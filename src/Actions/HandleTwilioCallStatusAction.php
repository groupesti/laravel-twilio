<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Carbon;
use Twilio\Models\TwilioCall;
use Twilio\Support\TwilioPayload;

final class HandleTwilioCallStatusAction
{
    public function __construct(
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(array $payload): ?TwilioCall
    {
        $sid = TwilioPayload::nullableString($payload['CallSid'] ?? null);

        if ($sid === null) {
            $this->audit->handle('call.status_missing_sid', [
                'source' => 'twilio',
                'level' => 'warning',
                'payload' => $payload,
            ]);

            return null;
        }

        $call = TwilioCall::firstOrNew(['twilio_sid' => $sid]);
        $status = TwilioPayload::nullableString($payload['CallStatus'] ?? null);
        $this->ensureStatus->handle('call', $status);

        $call->fill([
            'direction' => TwilioPayload::nullableString($payload['Direction'] ?? null) ?? $call->direction ?? 'unknown',
            'from' => TwilioPayload::nullableString($payload['From'] ?? null) ?? $call->from ?? '',
            'to' => TwilioPayload::nullableString($payload['To'] ?? null) ?? $call->to ?? '',
            'status' => $status ?? $call->status,
            'answered_by' => TwilioPayload::nullableString($payload['AnsweredBy'] ?? null),
            'duration' => TwilioPayload::nullableInteger($payload['CallDuration'] ?? null),
            'price' => TwilioPayload::nullableDecimal($payload['Price'] ?? null),
            'price_unit' => TwilioPayload::nullableString($payload['PriceUnit'] ?? null),
            'raw_payload' => array_merge($call->raw_payload ?? [], ['status_callback' => $payload]),
            'ended_at' => $status === 'completed' ? Carbon::now() : $call->ended_at,
        ]);

        if ($call->started_at === null) {
            $call->started_at = Carbon::now();
        }

        $call->save();

        $this->audit->handle('call.status_updated', [
            'source' => 'twilio',
            'auditable' => $call,
            'twilio_sid' => $sid,
            'status' => $status,
            'payload' => $payload,
        ]);

        return $call->refresh();
    }
}
