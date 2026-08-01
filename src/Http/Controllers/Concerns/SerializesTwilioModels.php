<?php

declare(strict_types=1);

namespace Twilio\Http\Controllers\Concerns;

use Twilio\Models\TwilioCall;
use Twilio\Models\TwilioConfig;
use Twilio\Models\TwilioMedia;
use Twilio\Models\TwilioMessage;
use Twilio\Models\TwilioStatus;
use Twilio\Services\TwilioStatusPresenter;

trait SerializesTwilioModels
{
    /**
     * @return array<string, mixed>|null
     */
    private function configPayload(?TwilioConfig $config): ?array
    {
        if ($config === null) {
            return null;
        }

        return [
            'id' => $config->id,
            'name' => $config->name,
            'account_sid' => $config->account_sid,
            'from_number' => $config->from_number,
            'messaging_service_sid' => $config->messaging_service_sid,
            'webhook_base_url' => $config->webhook_base_url,
            'validate_signature' => $config->validate_signature,
            'default_voice_locale' => $config->default_voice_locale,
            'default_voice_message' => $config->default_voice_message,
            'inbound_voice_message' => $config->inbound_voice_message,
            'enable_recording' => $config->enable_recording,
            'recording_mode' => $config->recording_mode,
            'enable_conference' => $config->enable_conference,
            'default_agent_phone' => $config->default_agent_phone,
            'is_active' => $config->is_active,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function messagePayload(TwilioMessage $message, TwilioStatusPresenter $presenter): array
    {
        return [
            'id' => $message->id,
            'sid' => $message->twilio_sid,
            'direction' => $message->direction,
            'channel' => $message->channel,
            'from' => $message->from,
            'to' => $message->to,
            'body' => $message->body,
            'status' => $message->status,
            'status_meta' => $presenter->present('message', $message->status),
            'media_count' => $message->media->count(),
            'created_at' => $message->created_at?->toDateTimeString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function callPayload(TwilioCall $call, TwilioStatusPresenter $presenter): array
    {
        return [
            'id' => $call->id,
            'sid' => $call->twilio_sid,
            'direction' => $call->direction,
            'from' => $call->from,
            'to' => $call->to,
            'status' => $call->status,
            'status_meta' => $presenter->present('call', $call->status),
            'locale' => $call->locale,
            'voice_mode' => $call->voice_mode,
            'agent_phone' => $call->agent_phone,
            'conference_name' => $call->conference_name,
            'duration' => $call->duration,
            'recording_url' => $call->recording_url,
            'created_at' => $call->created_at?->toDateTimeString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mediaPayload(TwilioMedia $media): array
    {
        return [
            'id' => $media->id,
            'message_id' => $media->twilio_message_id,
            'twilio_message_sid' => $media->twilio_message_sid,
            'media_sid' => $media->media_sid,
            'url' => $media->url,
            'content_type' => $media->content_type,
            'disk' => $media->disk,
            'local_path' => $media->local_path,
            'downloaded_at' => $media->downloaded_at?->toDateTimeString(),
            'created_at' => $media->created_at?->toDateTimeString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function statusPayload(TwilioStatus $status): array
    {
        return [
            'id' => $status->id,
            'type' => $status->type,
            'code' => $status->code,
            'label' => $status->label(),
            'color' => $status->color,
            'is_terminal' => $status->is_terminal,
            'sort_order' => $status->sort_order,
        ];
    }
}
