<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Throwable;
use Twilio\DTOs\VoiceCallData;
use Twilio\Exceptions\TwilioConfigurationException;
use Twilio\Exceptions\TwilioDeliveryException;
use Twilio\Interfaces\TwilioClientInterface;
use Twilio\Models\TwilioCall;
use Twilio\Services\TwilioConfigResolver;
use Twilio\Services\TwilioVoiceResponseFactory;
use Twilio\Support\TwilioWebhookUrl;
use Twilio\TwiML\VoiceResponse;

final class StartTwilioVoiceCallAction
{
    public function __construct(
        private readonly TwilioClientInterface $twilio,
        private readonly TwilioVoiceResponseFactory $voiceResponseFactory,
        private readonly TwilioWebhookUrl $webhookUrl,
        private readonly TwilioConfigResolver $config,
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    public function handle(VoiceCallData $data): TwilioCall
    {
        $from = $data->from ?: $this->config->fromNumber();

        if (! is_string($from) || $from === '') {
            throw TwilioConfigurationException::missingSender();
        }

        $call = TwilioCall::create([
            'direction' => 'outbound',
            'from' => $from,
            'to' => $data->to,
            'status' => 'queued',
            'locale' => $data->locale,
            'voice_mode' => $data->mode,
            'agent_phone' => $data->agentPhone,
            'message' => $data->message,
            'started_at' => Carbon::now(),
        ]);

        try {
            $conferenceName = $data->mode === 'conference'
                ? 'twilio-call-'.Str::uuid()->toString()
                : null;

            $twiml = $this->twiml($data, $conferenceName);

            $payload = [
                'twiml' => $twiml,
                'statusCallback' => $this->webhookUrl->route('twilio.calls.status'),
                'statusCallbackMethod' => 'POST',
                'statusCallbackEvent' => ['initiated', 'ringing', 'answered', 'completed'],
            ];

            if ($this->config->recordingEnabled()) {
                $payload['record'] = true;
                $payload['recordingChannels'] = str_contains($this->config->recordingMode(), 'dual') ? 'dual' : 'mono';
                $payload['recordingStatusCallback'] = $this->webhookUrl->route('twilio.calls.recording');
            }

            $twilioCall = $this->twilio->client()->calls->create($data->to, $from, $payload);
            $this->ensureStatus->handle('call', $twilioCall->status);

            $call->update([
                'twilio_sid' => $twilioCall->sid,
                'status' => $twilioCall->status,
                'conference_name' => $conferenceName,
            ]);

            $this->audit->handle('call.started', [
                'source' => 'twilio',
                'auditable' => $call,
                'twilio_sid' => $twilioCall->sid,
                'status' => $twilioCall->status,
                'payload' => $payload,
                'response' => [
                    'sid' => $twilioCall->sid,
                    'status' => $twilioCall->status,
                ],
            ]);

            if ($data->mode === 'conference' && $data->agentPhone !== null && $conferenceName !== null) {
                $this->dialAgentIntoConference($data->agentPhone, $from, $conferenceName);
            }
        } catch (Throwable $exception) {
            $call->update([
                'status' => 'failed',
                'raw_payload' => ['error' => $exception->getMessage()],
                'ended_at' => Carbon::now(),
            ]);

            $this->audit->handle('call.failed', [
                'source' => 'twilio',
                'auditable' => $call,
                'status' => 'failed',
                'payload' => $payload ?? [],
                'exception' => $exception,
            ]);

            throw TwilioDeliveryException::callFailed($exception);
        }

        return $call->refresh();
    }

    private function twiml(VoiceCallData $data, ?string $conferenceName): string
    {
        if ($data->mode === 'dial') {
            return (string) $this->dialTwiml($data);
        }

        if ($data->mode === 'conference' && $conferenceName !== null) {
            return (string) $this->conferenceTwiml($data, $conferenceName);
        }

        if ($data->mode === 'voicemail') {
            return (string) $this->voicemailTwiml($data);
        }

        return (string) $this->voiceResponseFactory->say($data->message, $data->locale);
    }

    private function dialTwiml(VoiceCallData $data): VoiceResponse
    {
        $agentPhone = $data->agentPhone ?: $this->config->defaultAgentPhone();
        $response = $this->voiceResponseFactory->say($data->message, $data->locale);

        if ($agentPhone !== null) {
            $dial = $response->dial('', $this->recordingAttributes());
            $dial->number($agentPhone);
        }

        return $response;
    }

    private function conferenceTwiml(VoiceCallData $data, string $conferenceName): VoiceResponse
    {
        $response = $this->voiceResponseFactory->say($data->message, $data->locale);
        $dial = $response->dial();
        $dial->conference($conferenceName, array_merge([
            'startConferenceOnEnter' => true,
            'endConferenceOnExit' => false,
            'statusCallback' => $this->webhookUrl->route('twilio.calls.status'),
            'statusCallbackEvent' => 'start end join leave mute hold',
        ], $this->config->recordingEnabled() ? [
            'record' => 'record-from-start',
            'recordingStatusCallback' => $this->webhookUrl->route('twilio.calls.recording'),
        ] : []));

        return $response;
    }

    private function voicemailTwiml(VoiceCallData $data): VoiceResponse
    {
        $response = $this->voiceResponseFactory->say($data->message, $data->locale);
        $response->record([
            'playBeep' => true,
            'maxLength' => 120,
            'recordingStatusCallback' => $this->webhookUrl->route('twilio.calls.recording'),
        ]);

        return $response;
    }

    private function dialAgentIntoConference(string $agentPhone, string $from, string $conferenceName): void
    {
        $response = new VoiceResponse;
        $dial = $response->dial();
        $dial->conference($conferenceName, [
            'startConferenceOnEnter' => true,
            'endConferenceOnExit' => false,
        ]);

        $this->twilio->client()->calls->create($agentPhone, $from, [
            'twiml' => (string) $response,
            'statusCallback' => $this->webhookUrl->route('twilio.calls.status'),
            'statusCallbackMethod' => 'POST',
        ]);

        $this->audit->handle('conference.agent_dialed', [
            'source' => 'twilio',
            'status' => 'queued',
            'payload' => [
                'agent_phone' => $agentPhone,
                'conference_name' => $conferenceName,
            ],
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function recordingAttributes(): array
    {
        if (! $this->config->recordingEnabled()) {
            return [];
        }

        return [
            'record' => $this->config->recordingMode(),
            'recordingStatusCallback' => $this->webhookUrl->route('twilio.calls.recording'),
        ];
    }
}
