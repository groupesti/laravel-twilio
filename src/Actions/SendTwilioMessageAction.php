<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Carbon;
use Throwable;
use Twilio\DTOs\SendMessageData;
use Twilio\Exceptions\TwilioConfigurationException;
use Twilio\Exceptions\TwilioDeliveryException;
use Twilio\Interfaces\TwilioClientInterface;
use Twilio\Models\TwilioMessage;
use Twilio\Services\TwilioConfigResolver;
use Twilio\Support\TwilioWebhookUrl;

final class SendTwilioMessageAction
{
    public function __construct(
        private readonly TwilioClientInterface $twilio,
        private readonly FindOrCreateTwilioConversationAction $findOrCreateConversation,
        private readonly TwilioWebhookUrl $webhookUrl,
        private readonly TwilioConfigResolver $config,
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    public function handle(SendMessageData $data): TwilioMessage
    {
        $from = $data->from ?: $this->config->fromNumber();
        $messagingServiceSid = $this->config->messagingServiceSid();

        if (! is_string($from) || $from === '') {
            $from = is_string($messagingServiceSid) ? $messagingServiceSid : '';
        }

        if ($from === '' && (! is_string($messagingServiceSid) || $messagingServiceSid === '')) {
            throw TwilioConfigurationException::missingSender();
        }

        $channel = $data->channel();
        $conversation = $this->findOrCreateConversation->handle($data->to, $from, $channel);

        $message = TwilioMessage::create([
            'twilio_conversation_id' => $conversation->id,
            'direction' => 'outbound-api',
            'channel' => $channel,
            'from' => $from,
            'to' => $data->to,
            'body' => $data->body,
            'status' => 'queued',
            'sent_at' => Carbon::now(),
        ]);

        $payload = [];

        try {
            $payload = [
                'body' => $data->body,
                'statusCallback' => $this->webhookUrl->route('twilio.messaging.status'),
            ];

            if ($data->mediaUrls !== []) {
                $payload['mediaUrl'] = $data->mediaUrls;
            }

            if (is_string($messagingServiceSid) && $messagingServiceSid !== '') {
                $payload['messagingServiceSid'] = $messagingServiceSid;
            } else {
                $payload['from'] = $from;
            }

            $twilioMessage = $this->twilio->client()->messages->create($data->to, $payload);
            $this->ensureStatus->handle('message', $twilioMessage->status);

            $message->update([
                'twilio_sid' => $twilioMessage->sid,
                'status' => $twilioMessage->status,
                'price' => $twilioMessage->price,
                'price_unit' => $twilioMessage->priceUnit,
            ]);

            $this->audit->handle('message.sent', [
                'source' => 'twilio',
                'auditable' => $message,
                'twilio_sid' => $twilioMessage->sid,
                'status' => $twilioMessage->status,
                'payload' => $payload,
                'response' => [
                    'sid' => $twilioMessage->sid,
                    'status' => $twilioMessage->status,
                    'price' => $twilioMessage->price,
                    'price_unit' => $twilioMessage->priceUnit,
                ],
            ]);
        } catch (Throwable $exception) {
            $message->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);

            $this->audit->handle('message.failed', [
                'source' => 'twilio',
                'auditable' => $message,
                'status' => 'failed',
                'payload' => $payload,
                'exception' => $exception,
            ]);

            throw TwilioDeliveryException::messageFailed($exception);
        }

        return $message->refresh();
    }
}
