<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Carbon;
use Twilio\Models\TwilioCall;
use Twilio\Services\TwilioConfigResolver;
use Twilio\Services\TwilioVoiceResponseFactory;
use Twilio\Support\TwilioPayload;
use Twilio\TwiML\VoiceResponse;

final class HandleInboundTwilioCallAction
{
    public function __construct(
        private readonly TwilioVoiceResponseFactory $voiceResponseFactory,
        private readonly TwilioConfigResolver $config,
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(array $payload): VoiceResponse
    {
        $locale = TwilioPayload::nullableString($payload['Locale'] ?? null)
            ?? $this->config->defaultVoiceLocale();
        $status = TwilioPayload::nullableString($payload['CallStatus'] ?? null) ?? 'received';
        $this->ensureStatus->handle('call', $status);

        $call = TwilioCall::updateOrCreate(
            ['twilio_sid' => TwilioPayload::nullableString($payload['CallSid'] ?? null)],
            [
                'direction' => 'inbound',
                'from' => (string) ($payload['From'] ?? ''),
                'to' => (string) ($payload['To'] ?? ''),
                'status' => $status,
                'locale' => $locale,
                'raw_payload' => $payload,
                'started_at' => Carbon::now(),
            ],
        );

        $this->audit->handle('call.received', [
            'source' => 'twilio',
            'auditable' => $call,
            'twilio_sid' => $call->twilio_sid,
            'status' => $status,
            'payload' => $payload,
        ]);

        return $this->voiceResponseFactory->inboundPrompt($locale);
    }
}
