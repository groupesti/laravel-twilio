<?php

declare(strict_types=1);

namespace Twilio\Actions;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Twilio\Models\TwilioMedia;
use Twilio\Models\TwilioMessage;
use Twilio\Support\TwilioPayload;

final class HandleInboundTwilioMessageAction
{
    public function __construct(
        private readonly FindOrCreateTwilioConversationAction $findOrCreateConversation,
        private readonly DownloadTwilioMediaAction $downloadMedia,
        private readonly EnsureTwilioStatusAction $ensureStatus,
        private readonly AuditTwilioEventAction $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(array $payload): TwilioMessage
    {
        $from = (string) ($payload['From'] ?? '');
        $to = (string) ($payload['To'] ?? '');
        $mediaCount = TwilioPayload::nullableInteger($payload['NumMedia'] ?? 0) ?? 0;
        $channel = $mediaCount > 0 ? 'mms' : 'sms';

        $conversation = $this->findOrCreateConversation->handle($from, $to, $channel);
        $status = TwilioPayload::nullableString($payload['SmsStatus'] ?? null) ?? 'received';
        $this->ensureStatus->handle('message', $status);

        $message = TwilioMessage::updateOrCreate(
            ['twilio_sid' => TwilioPayload::nullableString($payload['MessageSid'] ?? null)],
            [
                'twilio_conversation_id' => $conversation->id,
                'direction' => 'inbound',
                'channel' => $channel,
                'from' => $from,
                'to' => $to,
                'body' => TwilioPayload::nullableString($payload['Body'] ?? null),
                'status' => $status,
                'raw_payload' => $payload,
                'delivered_at' => Carbon::now(),
            ],
        );

        $this->audit->handle('message.received', [
            'source' => 'twilio',
            'auditable' => $message,
            'twilio_sid' => $message->twilio_sid,
            'status' => $status,
            'payload' => $payload,
        ]);

        for ($index = 0; $index < $mediaCount; $index++) {
            $url = TwilioPayload::nullableString($payload["MediaUrl{$index}"] ?? null);

            if ($url === null) {
                continue;
            }

            $media = TwilioMedia::updateOrCreate(
                [
                    'twilio_message_id' => $message->id,
                    'url' => $url,
                ],
                [
                    'twilio_message_sid' => $message->twilio_sid,
                    'media_sid' => TwilioPayload::nullableString($payload["MediaSid{$index}"] ?? null),
                    'content_type' => TwilioPayload::nullableString($payload["MediaContentType{$index}"] ?? null),
                    'raw_payload' => $payload,
                ],
            );

            try {
                $this->downloadMedia->handle($media);
            } catch (\Throwable $exception) {
                $this->audit->handle('media.download_failed', [
                    'source' => 'twilio',
                    'auditable' => $media,
                    'twilio_sid' => $message->twilio_sid,
                    'payload' => ['url' => $url],
                    'exception' => $exception,
                ]);

                Log::warning('Twilio media local download failed.', [
                    'twilio_media_id' => $media->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $message->refresh();
    }
}
